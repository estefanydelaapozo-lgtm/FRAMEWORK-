# Evidencias de pruebas
- Ejecutadas con un script de Playwright (`prueba.py`), generado con ayuda de IA, no con Playwright MCP.
- Entorno de prueba: PHP 8.4, base SQLite y cola síncrona. No se probó con Docker, PostgreSQL ni el worker.
- `phpunit.txt`: prueba del backend (1 prueba, 14 verificaciones).
- Capturas 1 a 6 y sus `.yml`: recorrido de cliente, bodega y administrador.
- `console.log`: el error ERR_NAME_NOT_RESOLVED es un recurso externo que no cargó en el entorno sin acceso a ese dominio.
