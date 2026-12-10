# Librería: pedidos de libros en línea (Laravel)

Ejecutar: `docker compose up --build` y abrir http://localhost:8000
Usuarios: cliente@demo.com, bodega@demo.com, admin@demo.com (clave `password`).
Pruebas: `docker compose exec -e DB_CONNECTION=sqlite -e DB_DATABASE=:memory: app php artisan test`

| Requisito | Dónde está (src/) |
|---|---|
| Middleware | app/Http/Middleware (token y rol) |
| MVC | app/Models, app/Http/Controllers, resources/views/panel.blade.php |
| ORM Eloquent | app/Models (relaciones y casts) |
| API conectada | routes/api.php, consumida por el panel |
| Flujo de estados | app/Enums/OrderStatus.php |
| Transacciones y concurrencia | app/Services/OrderService.php (transaction + lockForUpdate) |
| Auditoría | app/Models/AuditLog.php |
| Segundo plano | app/Jobs/NotificarPedido.php + servicio `worker` |

Estados: pendiente → pagado → preparando → enviado → entregado (cancelable en pendiente o pagado; devuelve stock).
La notificación es simulada: se escribe en storage/logs/laravel.log y en la auditoría.
