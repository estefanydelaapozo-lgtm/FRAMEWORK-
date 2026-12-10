<?php
namespace App\Http\Controllers;
use App\Enums\OrderStatus;
use App\Models\{AuditLog, Order, Product};
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller {
    public function __construct(private OrderService $service) {}

    public function productos() { return Product::orderBy('id')->get(); }

    public function index(Request $r) {
        return Order::with('items.product', 'user')
            ->when($r->user()->role === 'cliente', fn ($q) => $q->where('user_id', $r->user()->id))
            ->latest('id')->get();
    }
    public function store(Request $r) {
        $d = $r->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|distinct|exists:products,id',
            'items.*.cantidad' => 'required|integer|min:1',
        ]);
        return response()->json($this->service->crear($r->user(), $d['items']), 201);
    }
    public function estado(Request $r, int $id) {
        $d = $r->validate(['estado' => ['required', Rule::enum(OrderStatus::class)]]);
        $nuevo = OrderStatus::from($d['estado']);
        $u = $r->user();
        if ($u->role === 'cliente') {
            // El cliente solo paga o cancela sus propios pedidos
            abort_unless(Order::findOrFail($id)->user_id === $u->id
                && in_array($nuevo, [OrderStatus::Pagado, OrderStatus::Cancelado]), 403, 'Acción no permitida');
        }
        return $this->service->cambiarEstado($u, $id, $nuevo);
    }
    public function crearLibro(Request $r) {
        $d = $r->validate(['nombre' => 'required|string|max:120|unique:products', 'autor' => 'required|string|max:120',
            'precio' => 'required|numeric|min:0.01', 'stock' => 'required|integer|min:0']);
        return DB::transaction(function () use ($r, $d) {
            $p = Product::create($d);
            AuditLog::registrar($r->user()->id, null, 'libro_creado', ['libro' => $p->nombre]);
            return response()->json($p, 201);
        });
    }
    public function reponer(Request $r, int $id) {
        $d = $r->validate(['cantidad' => 'required|integer|min:1|max:1000']);
        return DB::transaction(function () use ($r, $d, $id) {
            $p = Product::lockForUpdate()->findOrFail($id);
            $p->increment('stock', $d['cantidad']);
            AuditLog::registrar($r->user()->id, null, 'stock_repuesto', ['libro' => $p->nombre, 'cantidad' => $d['cantidad']]);
            return $p;
        });
    }
    public function auditoria() { return AuditLog::latest('id')->limit(50)->get(); }
}
