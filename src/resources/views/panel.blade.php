<!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Librería Marcapáginas</title>
<link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box}body{margin:0;font:15px Figtree,system-ui,sans-serif;background:#f3f4f6;color:#111827}
h1{font-size:20px;font-weight:600;color:#1f2937;margin:0}h2{font-size:28px;margin:6px 0;color:#1f2937}h3{font-size:16px;margin:0 0 10px}
.w{max-width:1280px;margin:auto;padding:0 24px}nav{background:#fff;border-bottom:1px solid #f3f4f6}nav .w{display:flex;gap:28px;align-items:stretch;min-height:64px;flex-wrap:wrap}
.marca{align-self:center;font-weight:600;font-size:18px}nav a{display:flex;align-items:center;color:#6b7280;text-decoration:none;border-bottom:2px solid transparent;font-weight:500}
nav a.on{color:#111827;border-color:#6366f1}.quien{margin-left:auto;align-self:center;color:#6b7280}
header{background:#fff;box-shadow:0 1px 3px #0000001a}header .w{padding-top:22px;padding-bottom:22px}main.w{padding-top:40px;padding-bottom:40px}
.grid{display:grid;gap:24px;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));margin-bottom:24px}
.card{background:#fff;border-radius:8px;padding:24px;box-shadow:0 1px 2px #0000000d;margin-bottom:16px}.stat{text-align:center;color:#6b7280;margin:0}
.tablero{display:flex;gap:14px;overflow-x:auto;align-items:flex-start}.col{min-width:220px;flex:1}.tablero .card{padding:16px}
.tapa{height:170px;border-radius:6px;background:#1f2937;color:#fff;padding:16px;display:flex;flex-direction:column;justify-content:space-between;font-weight:600;font-size:18px;margin-bottom:12px}
button,.btn{display:inline-block;font:600 12px Figtree,system-ui;text-transform:uppercase;letter-spacing:.1em;background:#1f2937;color:#fff;border:1px solid #1f2937;border-radius:6px;padding:9px 16px;cursor:pointer;margin:4px 4px 0 0}
button:hover{background:#374151}button.sec{background:#fff;color:#374151;border-color:#d1d5db}button:disabled{opacity:.4}
input,select{font:inherit;padding:9px 12px;border:1px solid #d1d5db;border-radius:6px;margin:4px 0;max-width:100%;background:#fff}:focus-visible{outline:2px solid #6366f1}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:8px}td,th{text-align:left;padding:14px;border-bottom:1px solid #f3f4f6}.scroll{overflow-x:auto}
.estado{background:#eef2ff;color:#4338ca;border-radius:20px;padding:3px 10px}.poco{color:#dc2626;font-weight:600}
.centro{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}.centro .card{width:100%;max-width:420px;text-align:center}.centro input,.centro select,.centro button{width:100%}
#msg{position:fixed;bottom:18px;right:18px;background:#1f2937;color:#fff;padding:12px 18px;border-radius:8px}#msg:empty{display:none}
</style></head><body><div id="root"></div><div id="msg" role="status"></div>
<script>
let token, user, carrito = {}, libros = [], pedidos = [];
const $ = id => document.getElementById(id);
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => `&#${c.charCodeAt(0)};`);
const plata = n => '$' + Number(n).toFixed(2);
const flujo = {pendiente:['pagado','cancelado'],pagado:['preparando','cancelado'],preparando:['enviado'],enviado:['entregado']};
const verbo = {pagado:'Registrar pago',preparando:'Empezar a preparar',enviado:'Marcar enviado',entregado:'Marcar entregado',cancelado:'Cancelar'};
const columnas = {pendiente:'Por pagar',pagado:'Pagados',preparando:'Empacando',enviado:'En camino',entregado:'Entregados'};
const menus = {cliente:['inicio','catalogo','carrito','tablero','pedidos'],bodega:['inicio','tablero','pedidos','inventario'],admin:['inicio','tablero','pedidos','inventario','ventas','auditoria']};
const nombres = {inicio:'Dashboard',catalogo:'Catálogo',carrito:'Carrito',tablero:'Tablero',pedidos:'Pedidos',inventario:'Inventario',ventas:'Ventas',auditoria:'Auditoría'};
const avisar = t => { $('msg').textContent = t; clearTimeout(window.t); window.t = setTimeout(()=>$('msg').textContent='', 3500); };

async function api(url, method='GET', body) {
  const r = await fetch('/api/'+url, {method, headers:{'Content-Type':'application/json',Accept:'application/json',...(token&&{Authorization:'Bearer '+token})}, body:body&&JSON.stringify(body)});
  const d = await r.json().catch(()=>({}));
  if (!r.ok) { avisar(d.message || 'No se pudo completar'); throw d; }
  return d;
}
const centro = h => $('root').innerHTML = `<div class="centro"><div class="card">${h}</div></div>`;
function bienvenida() {
  centro(`<h1>Librería Marcapáginas</h1><p>Pide tus libros y sigue tu envío.</p><button onclick="pantallaLogin()">Iniciar sesión</button><button class="sec" onclick="pantallaRegistro()">Crear cuenta</button>`);
}
function pantallaLogin() {
  centro(`<h1>Iniciar sesión</h1><input id="email" type="email" value="cliente@demo.com" aria-label="Correo"><input id="pass" type="password" value="password" aria-label="Contraseña"><button onclick="entrar()">Entrar</button><button class="sec" onclick="bienvenida()">Volver</button>`);
}
function pantallaRegistro() {
  centro(`<h1>Crear cuenta</h1><input id="nom" placeholder="Nombre"><input id="email" type="email" placeholder="Correo"><input id="pass" type="password" placeholder="Contraseña (mínimo 8)"><button onclick="registrar()">Registrarme</button><button class="sec" onclick="bienvenida()">Volver</button>`);
}
async function registrar() {
  await api('registro','POST',{name:$('nom').value,email:$('email').value,password:$('pass').value});
  entrar();
}
async function entrar() {
  ({token, user} = await api('login','POST',{email:$('email').value,password:$('pass').value}));
  carrito = {}; location.hash = menus[user.role][0]; pintar();
}
async function salir() { await api('logout','POST').catch(()=>{}); token = user = null; location.hash=''; bienvenida(); }

const boton = o => (flujo[o.status]||[]).filter(e=>user.role!=='cliente'||['pagado','cancelado'].includes(e))
  .map(e=>`<button class="${e==='cancelado'?'sec':''}" onclick="mover(${o.id},'${e}')">${verbo[e]}</button>`).join('');
const detalle = o => o.items.map(i=>`${i.cantidad} × ${esc(i.product.nombre)}`).join('<br>');
const tabla = (cab, filas) => `<div class="scroll"><table><tr>${cab.map(c=>`<th>${c}</th>`).join('')}</tr>${filas.join('')}</table></div>`;
const tapa = p => `<div class="tapa"><span>${esc(p.nombre)}</span><small>${esc(p.autor)}</small></div>`;

const vistas = {
  inicio: () => `<div class="card">Has iniciado sesión como ${esc(user.role)}.</div><div class="grid">${[[libros.length,'Libros'],[pedidos.length,'Pedidos'],[pedidos.filter(o=>o.status==='entregado').length,'Entregados']].map(([n,t])=>`<div class="card stat"><h2>${n}</h2>${t}</div>`).join('')}</div><div class="card"><button onclick="location.hash='${user.role==='cliente'?'catalogo':'tablero'}'">${user.role==='cliente'?'Ir al catálogo':'Ir al tablero'}</button></div>`,
  catalogo: () => `<div class="grid">${libros.map((p,i)=>`<div class="card">${tapa(p,i)}<b>${plata(p.precio)}</b> <span class="${p.stock<5?'poco':''}">${p.stock} disponibles</span><br><button ${p.stock?'':'disabled'} onclick="agregar(${p.id})">Agregar al carrito</button></div>`).join('')}</div>`,
  carrito: () => { const l = libros.filter(p=>carrito[p.id]);
    return l.length ? tabla(['Libro','Cantidad','Subtotal',''], l.map(p=>`<tr><td>${esc(p.nombre)}</td><td><input type="number" min="1" value="${carrito[p.id]}" onchange="carrito[${p.id}]=Math.max(1,parseInt(this.value)||1);pintar()" style="width:80px"></td><td>${plata(p.precio*carrito[p.id])}</td><td><button class="sec" onclick="delete carrito[${p.id}];pintar()">Quitar</button></td></tr>`))
      + `<h2>Total ${plata(l.reduce((s,p)=>s+p.precio*carrito[p.id],0))}</h2><button onclick="comprar()">Confirmar pedido</button>` : '<p>Tu carrito está vacío. <a href="#catalogo">Ver el catálogo</a></p>'; },
  tablero: () => `<div class="tablero">${Object.entries(columnas).map(([e,t])=>{const l=pedidos.filter(o=>o.status===e);
    return `<section class="col"><h3>${t} (${l.length})</h3>${l.map(o=>`<div class="card"><b>Pedido #${o.id}</b><br><small>${esc(o.user.name)}, ${new Date(o.created_at).toLocaleTimeString('es',{hour:'2-digit',minute:'2-digit'})}</small><p>${detalle(o)}</p><b>${plata(o.total)}</b><br>${boton(o)}</div>`).join('')}</section>`}).join('')}</div>`,
  pedidos: () => pedidos.length ? tabla(['N.º','Cliente','Libros','Total','Estado','Acciones'], pedidos.map(o=>`<tr><td>${o.id}</td><td>${esc(o.user.name)}</td><td>${detalle(o)}</td><td>${plata(o.total)}</td><td><span class="estado">${o.status}</span></td><td>${boton(o)}</td></tr>`)) : '<p>Aún no hay pedidos.</p>',
  inventario: () => (user.role==='admin' ? `<div class="card"><h3>Nuevo libro</h3><input id="n" placeholder="Título"> <input id="a" placeholder="Autor"> <input id="p" type="number" step="0.01" placeholder="Precio"> <input id="s" type="number" placeholder="Stock"> <button onclick="nuevoLibro()">Guardar libro</button></div>` : '')
    + tabla(['Título','Autor','Precio','Stock',''], libros.map(p=>`<tr><td>${esc(p.nombre)}</td><td>${esc(p.autor)}</td><td>${plata(p.precio)}</td><td class="${p.stock<5?'poco':''}">${p.stock}</td><td><button onclick="reponer(${p.id})">Reponer 5</button></td></tr>`)),
  ventas: () => { const v = pedidos.filter(o=>!['pendiente','cancelado'].includes(o.status)), u = {};
    v.forEach(o=>o.items.forEach(i=>u[i.product.nombre]=(u[i.product.nombre]||0)+i.cantidad));
    return `<div class="grid"><div class="card">Ingresos<h2>${plata(v.reduce((s,o)=>s+Number(o.total),0))}</h2></div><div class="card">Pedidos pagados<h2>${v.length}</h2></div></div><h3>Libros vendidos</h3>` + tabla(['Libro','Unidades'], Object.entries(u).sort((a,b)=>b[1]-a[1]).map(([n,c])=>`<tr><td>${esc(n)}</td><td>${c}</td></tr>`)); },
  auditoria: async () => tabla(['Fecha','Pedido','Acción','Detalle'], (await api('auditoria')).map(a=>`<tr><td>${new Date(a.created_at).toLocaleString('es')}</td><td>${a.order_id??''}</td><td>${esc(a.accion.replaceAll('_',' '))}</td><td>${esc(Object.entries(a.detalle).map(x=>x.join(': ')).join(', '))}</td></tr>`))
};
async function pintar() {
  if (!user) return bienvenida();
  let v = location.hash.slice(1); if (!menus[user.role].includes(v)) v = menus[user.role][0];
  [libros, pedidos] = await Promise.all([api('productos'), api('pedidos')]);
  const html = await vistas[v]();
  const n = Object.values(carrito).reduce((a,b)=>a+b,0);
  $('root').innerHTML = `<nav><div class="w"><span class="marca">Marcapáginas</span>
    ${menus[user.role].map(m=>`<a href="#${m}" class="${m===v?'on':''}">${nombres[m]}${m==='carrito'&&n?` (${n})`:''}</a>`).join('')}
    <span class="quien">${esc(user.name)} <button class="sec" onclick="salir()">Salir</button></span></div></nav>
    <header><div class="w"><h1>${nombres[v]}</h1></div></header><main class="w">${html}</main>`;
}
const agregar = id => { carrito[id]=(carrito[id]||0)+1; avisar('Agregado al carrito'); pintar(); };
async function comprar() {
  await api('pedidos','POST',{items:Object.entries(carrito).map(([id,c])=>({product_id:+id,cantidad:c}))});
  carrito = {}; avisar('Pedido creado'); location.hash = 'tablero';
}
async function mover(id,estado) { await api(`pedidos/${id}/estado`,'PATCH',{estado}).finally(pintar); avisar('Pedido actualizado'); }
async function reponer(id) { await api(`productos/${id}/stock`,'PATCH',{cantidad:5}); avisar('Stock repuesto'); pintar(); }
async function nuevoLibro() { await api('productos','POST',{nombre:$('n').value,autor:$('a').value,precio:$('p').value,stock:$('s').value}); avisar('Libro guardado'); pintar(); }
onhashchange = () => user && pintar();
bienvenida();
</script></body></html>
