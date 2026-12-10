<?php
namespace App\Services;
use App\Enums\OrderStatus;
use App\Jobs\NotificarPedido;
use App\Models\{AuditLog, Order, Product, User};
use Illuminate\Support\Facades\DB;

class OrderService {
    public function crear(User $user, array $items): Order {
        return DB::transaction(function () use ($user, $items) {
            $order = Order::create(['user_id' => $user->id, 'status' => OrderStatus::Pendiente, 'total' => 0]);
            $total = 0;
            // Orden fijo de bloqueo para evitar deadlocks
            foreach (collect($items)->sortBy('product_id') as $item) {
                $p = Product::lockForUpdate()->findOrFail($item['product_id']);
                abort_if($p->stock < $item['cantidad'], 409, "Stock insuficiente: {$p->nombre}");
                $p->decrement('stock', $item['cantidad']);
                $order->items()->create(['product_id' => $p->id, 'cantidad' => $item['cantidad'], 'precio' => $p->precio]);
                $total += $p->precio * $item['cantidad'];
            }
            $order->update(['total' => $total]);
            AuditLog::registrar($user->id, $order->id, 'creado', ['total' => $total]);
            NotificarPedido::dispatch($order->id, 'pendiente')->afterCommit();
            return $order->load('items.product');
        }, 3);
    }

    public function cambiarEstado(User $user, int $id, OrderStatus $nuevo): Order {
        return DB::transaction(function () use ($user, $id, $nuevo) {
            $order = Order::lockForUpdate()->findOrFail($id);
            $anterior = $order->status;
            abort_unless(in_array($nuevo, $anterior->siguientes()), 422, "No se puede pasar de {$anterior->value} a {$nuevo->value}");
            if ($nuevo === OrderStatus::Cancelado) {
                foreach ($order->items->sortBy('product_id') as $i) {
                    Product::whereKey($i->product_id)->increment('stock', $i->cantidad);
                }
            }
            $order->update(['status' => $nuevo]);
            AuditLog::registrar($user->id, $order->id, 'cambio_estado', ['de' => $anterior->value, 'a' => $nuevo->value]);
            NotificarPedido::dispatch($order->id, $nuevo->value)->afterCommit();
            return $order->load('items.product');
        }, 3);
    }
}
