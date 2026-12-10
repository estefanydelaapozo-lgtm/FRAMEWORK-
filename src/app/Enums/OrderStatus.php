<?php
namespace App\Enums;

enum OrderStatus: string {
    case Pendiente = 'pendiente';
    case Pagado = 'pagado';
    case Preparando = 'preparando';
    case Enviado = 'enviado';
    case Entregado = 'entregado';
    case Cancelado = 'cancelado';

    public function siguientes(): array {
        return match ($this) {
            self::Pendiente => [self::Pagado, self::Cancelado],
            self::Pagado => [self::Preparando, self::Cancelado],
            self::Preparando => [self::Enviado],
            self::Enviado => [self::Entregado],
            default => [],
        };
    }
}
