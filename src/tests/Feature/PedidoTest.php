<?php
namespace Tests\Feature;
use App\Models\{Product, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PedidoTest extends TestCase {
    use RefreshDatabase;
    protected $seed = true;

    private function como(string $rol): static {
        $t = $this->postJson('/api/login', ['email' => "$rol@demo.com", 'password' => 'password'])->json('token');
        return $this->withToken($t);
    }
    public function test_flujo_stock_roles_y_auditoria(): void {
        $this->getJson('/api/pedidos')->assertStatus(401);
        $p = Product::first();
        $id = $this->como('cliente')->postJson('/api/pedidos', ['items' => [['product_id' => $p->id, 'cantidad' => 2]]])->assertCreated()->json('id');
        $this->assertSame(8, $p->fresh()->stock);
        $this->postJson('/api/pedidos', ['items' => [['product_id' => $p->id, 'cantidad' => 99]]])->assertStatus(409);
        $this->assertDatabaseCount('orders', 1); // rollback
        $url = "/api/pedidos/$id/estado";
        $this->patchJson($url, ['estado' => 'enviado'])->assertForbidden();
        $this->como('bodega')->patchJson($url, ['estado' => 'enviado'])->assertStatus(422);
        $this->patchJson($url, ['estado' => 'cancelado'])->assertOk();
        $this->assertSame(10, $p->fresh()->stock);
        $this->assertDatabaseHas('audit_logs', ['accion' => 'notificacion_enviada']);
        $this->getJson('/api/auditoria')->assertForbidden();
        $this->patchJson("/api/productos/{$p->id}/stock", ['cantidad' => 5])->assertOk()->assertJson(['stock' => 15]);
        $this->como('admin')->postJson('/api/productos', ['nombre' => 'Nuevo', 'autor' => 'Autora', 'precio' => 5, 'stock' => 1])->assertCreated();
    }
}
