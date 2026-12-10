<?php
namespace App\Models;

class AuditLog extends \Illuminate\Database\Eloquent\Model {
    protected $guarded = [];
    protected $casts = ["detalle" => "array"];
    public static function registrar(?int $userId, ?int $orderId, string $accion, array $detalle = []): void {
        static::create(["user_id" => $userId, "order_id" => $orderId, "accion" => $accion, "detalle" => $detalle]);
    }
}
