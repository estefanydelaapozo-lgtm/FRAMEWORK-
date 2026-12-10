# Recorrido con los tres roles. Uso: python prueba.py [url]  (usa una base recién sembrada)
import sys, pathlib
from playwright.sync_api import sync_playwright
out = pathlib.Path(__file__).parent
log = []
def paso(g, n, nombre):
    g.wait_for_timeout(600)
    g.screenshot(path=str(out / f'{n}-{nombre}.png'))
    (out / f'{n}-{nombre}.yml').write_text(g.locator('body').aria_snapshot(), encoding='utf-8')
    log.append(f'OK {n} {nombre}')
def entrar(g, rol):
    g.click('text=Iniciar sesión'); g.fill('#email', f'{rol}@demo.com'); g.click('text=Entrar'); g.wait_for_selector('.stat')
with sync_playwright() as p:
    b = p.chromium.launch(); g = b.new_page(viewport={'width': 1280, 'height': 720})
    g.on('console', lambda m: log.append(f'consola {m.type}: {m.text}'))
    g.on('pageerror', lambda e: log.append(f'ERROR {e}'))
    g.goto(sys.argv[1] if len(sys.argv) > 1 else 'http://localhost:8000')
    entrar(g, 'cliente'); g.click('nav >> text=Catálogo'); g.click('text=Agregar al carrito >> nth=0'); g.click('nav >> text=Carrito')
    g.click('text=Confirmar pedido'); g.wait_for_selector('text=Pedido #'); paso(g, 1, 'pedido-creado')
    g.click('text=Registrar pago'); g.wait_for_selector('text=Empezar a preparar', state='detached'); paso(g, 2, 'pagado')
    g.click('text=Salir'); entrar(g, 'bodega'); g.click('nav >> text=Tablero')
    for t in ['Empezar a preparar', 'Marcar enviado', 'Marcar entregado']:
        g.click(f'button:has-text("{t}")')
    paso(g, 3, 'entregado')
    g.click('text=Salir'); entrar(g, 'admin')
    for n, m in [(4, 'Inventario'), (5, 'Ventas'), (6, 'Auditoría')]:
        g.click(f'nav >> text={m}'); g.wait_for_selector(f'h1:has-text("{m}")'); paso(g, n, m.lower().replace('í', 'i'))
    b.close()
(out / 'console.log').write_text('\n'.join(log), encoding='utf-8')
print('\n'.join(log))
