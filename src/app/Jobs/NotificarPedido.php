<?php
namespace App\Jobs;
use App\Models\AuditLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class NotificarPedido implements ShouldQueue {
    use Queueable;
    public int $tries = 3;
    public function __construct(public int $orderId, public string $estado) {}
    public function handle(): void {
        Log::info("Notificación: pedido #{$this->orderId} está {$this->estado}"); // simula el correo
        AuditLog::registrar(null, $this->orderId, 'notificacion_enviada', ['estado' => $this->estado]);
    }
}
