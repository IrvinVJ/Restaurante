<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#c2410c">
    <title>Carta · Mesa {{ $mesa->IdMesa }}{{ $empresa ? ' · ' . $empresa->NombreEmpresa : '' }}</title>
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">
    <style>
        :root {
            --primario: #c2410c; --primario-osc: #9a3412; --fondo: #faf7f5; --tarjeta: #fff;
            --texto: #1f1b18; --suave: #6b625c; --borde: #ece6e1;
            --pend: #b45309; --pend-bg: #fef3c7; --proc: #1d4ed8; --proc-bg: #dbeafe;
            --listo: #047857; --listo-bg: #d1fae5; --entr: #4b5563; --entr-bg: #e5e7eb;
        }
        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
        body { margin: 0; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; background: var(--fondo); color: var(--texto); padding-bottom: 96px; }
        header { background: linear-gradient(135deg, var(--primario), var(--primario-osc)); color: #fff; padding: 18px 16px 22px; }
        .marca { display: flex; align-items: center; gap: 12px; }
        .marca img { width: 48px; height: 48px; border-radius: 12px; object-fit: cover; background: #fff; }
        .marca h1 { font-size: 1.15rem; margin: 0; line-height: 1.2; }
        .marca small { opacity: .85; }
        .chip-mesa { margin-left: auto; background: rgba(255,255,255,.18); padding: 6px 12px; border-radius: 999px; font-weight: 700; white-space: nowrap; }
        nav.cats { position: sticky; top: 0; z-index: 5; background: var(--fondo); display: flex; gap: 8px; overflow-x: auto; padding: 12px 16px; border-bottom: 1px solid var(--borde); scrollbar-width: none; }
        nav.cats::-webkit-scrollbar { display: none; }
        nav.cats a { flex: 0 0 auto; padding: 8px 14px; border-radius: 999px; background: var(--tarjeta); border: 1px solid var(--borde); color: var(--texto); text-decoration: none; font-size: .9rem; font-weight: 600; }
        nav.cats a.activa { background: var(--primario); color: #fff; border-color: var(--primario); }
        main { padding: 8px 16px; max-width: 720px; margin: 0 auto; }
        section h2 { font-size: 1rem; text-transform: uppercase; letter-spacing: .04em; color: var(--suave); margin: 20px 0 10px; scroll-margin-top: 64px; }
        .plato { display: flex; align-items: center; gap: 12px; background: var(--tarjeta); border: 1px solid var(--borde); border-radius: 14px; padding: 14px; margin-bottom: 10px; }
        .plato .info { flex: 1; min-width: 0; }
        .plato .nombre { font-weight: 600; }
        .plato .precio { color: var(--primario); font-weight: 700; margin-top: 4px; }
        .plato .foto { width: 76px; height: 76px; border-radius: 12px; object-fit: cover; flex: 0 0 auto; background: var(--borde); }
        .plato.agotado { opacity: .6; }
        .plato.agotado .foto { filter: grayscale(1); }
        .plato.agotado .precio { color: var(--suave); text-decoration: line-through; }
        .b-agotado { background: #fee2e2; color: #b91c1c; margin-top: 6px; }
        .btn { border: 0; border-radius: 12px; font-weight: 700; cursor: pointer; font-size: 1rem; }
        .btn-add { width: 44px; height: 44px; background: var(--primario); color: #fff; flex: 0 0 auto; }
        .btn-add:active { transform: scale(.94); }
        .contador { display: flex; align-items: center; gap: 8px; }
        .contador button { width: 36px; height: 36px; border-radius: 10px; border: 1px solid var(--borde); background: #fff; font-size: 1rem; cursor: pointer; }
        .contador span { min-width: 22px; text-align: center; font-weight: 700; }
        .barra { position: fixed; left: 0; right: 0; bottom: 0; padding: 12px 16px calc(12px + env(safe-area-inset-bottom)); background: #fff; border-top: 1px solid var(--borde); display: flex; gap: 10px; z-index: 10; }
        .barra .btn { flex: 1; padding: 14px; }
        .btn-primario { background: var(--primario); color: #fff; }
        .btn-secundario { background: #fff; color: var(--texto); border: 1px solid var(--borde) !important; }
        .btn[disabled] { opacity: .45; cursor: not-allowed; }
        .hoja-fondo { position: fixed; inset: 0; background: rgba(0,0,0,.45); z-index: 20; display: none; }
        .hoja { position: fixed; left: 0; right: 0; bottom: 0; max-height: 88vh; overflow-y: auto; background: #fff; border-radius: 20px 20px 0 0; z-index: 21; padding: 18px 16px calc(18px + env(safe-area-inset-bottom)); transform: translateY(100%); transition: transform .25s ease; }
        .hoja.abierta { transform: translateY(0); }
        .hoja-fondo.abierta { display: block; }
        .hoja h3 { margin: 0 0 4px; font-size: 1.15rem; }
        .hoja .cerrar { position: absolute; right: 12px; top: 12px; background: none; border: 0; font-size: 1.3rem; color: var(--suave); cursor: pointer; padding: 6px; }
        .linea { border-bottom: 1px solid var(--borde); padding: 12px 0; }
        .linea .fila { display: flex; align-items: center; gap: 10px; }
        .linea .nombre { flex: 1; font-weight: 600; }
        .linea .sub { font-weight: 700; white-space: nowrap; }
        .linea input { width: 100%; margin-top: 8px; border: 1px solid var(--borde); border-radius: 10px; padding: 9px 10px; font-size: .9rem; }
        .linea .nota { font-size: .85rem; color: var(--suave); margin-top: 4px; }
        .quitar { background: none; border: 0; color: #b91c1c; font-size: 1rem; cursor: pointer; padding: 6px; }
        .total { display: flex; justify-content: space-between; font-weight: 800; font-size: 1.1rem; padding: 14px 0; }
        .badge { display: inline-block; font-size: .72rem; font-weight: 700; padding: 3px 8px; border-radius: 999px; white-space: nowrap; }
        .b-pendiente { background: var(--pend-bg); color: var(--pend); }
        .b-en_proceso { background: var(--proc-bg); color: var(--proc); }
        .b-listo { background: var(--listo-bg); color: var(--listo); }
        .b-entregado { background: var(--entr-bg); color: var(--entr); }
        .estado-pedido { display: flex; gap: 10px; align-items: center; background: var(--fondo); border-radius: 14px; padding: 12px; margin: 10px 0 6px; }
        .estado-pedido i { font-size: 1.5rem; }
        .aviso { font-size: .85rem; color: var(--suave); margin: 6px 0 0; }
        .vacio { text-align: center; color: var(--suave); padding: 24px 0; }
        .toast { position: fixed; left: 50%; bottom: 96px; transform: translateX(-50%); background: #1f1b18; color: #fff; padding: 10px 16px; border-radius: 12px; font-size: .9rem; z-index: 30; display: none; max-width: 90vw; text-align: center; }
        .punto { width: 8px; height: 8px; border-radius: 50%; background: #fff; display: inline-block; margin-left: 6px; vertical-align: middle; }
    </style>
</head>
<body>
<header>
    <div class="marca">
        @if ($empresa && $empresa->LogoEmpresa)
            <img src="{{ asset('storage/' . $empresa->LogoEmpresa) }}" alt="">
        @endif
        <div>
            <h1>{{ $empresa->NombreEmpresa ?? 'Nuestra carta' }}</h1>
            <small>Elige tus platos y envía tu pedido</small>
        </div>
        <span class="chip-mesa"><i class="fas fa-chair"></i> Mesa {{ $mesa->IdMesa }}</span>
    </div>
</header>

<nav class="cats" id="cats">
    @foreach ($categorias as $cat)
        @if ($platos->where('IdCategoriaPlatos', $cat->IdCategoriaPlatos)->count())
            <a href="#cat-{{ $cat->IdCategoriaPlatos }}">{{ $cat->NombreCategoriaPlato }}</a>
        @endif
    @endforeach
</nav>

<main>
    @foreach ($categorias as $cat)
        @php($lista = $platos->where('IdCategoriaPlatos', $cat->IdCategoriaPlatos))
        @if ($lista->count())
            <section id="cat-{{ $cat->IdCategoriaPlatos }}">
                <h2>{{ $cat->NombreCategoriaPlato }}</h2>
                @foreach ($lista as $p)
                    <div class="plato {{ $p->Disponible ? '' : 'agotado' }}">
                        @if ($conFotos && $p->FotoPlato)
                            <img class="foto" src="{{ $p->urlFoto() }}" alt="{{ $p->NombrePlato }}" loading="lazy" width="76" height="76">
                        @endif
                        <div class="info">
                            <div class="nombre">{{ $p->NombrePlato }}</div>
                            <div class="precio">S/ {{ number_format($p->PrecioPlato, 2) }}</div>
                            @unless ($p->Disponible)
                                <span class="badge b-agotado">Agotado por hoy</span>
                            @endunless
                        </div>
                        @if ($p->Disponible)
                            <button class="btn btn-add" data-agregar="{{ $p->IdPlato }}" aria-label="Agregar {{ $p->NombrePlato }}">
                                <i class="fas fa-plus"></i>
                            </button>
                        @endif
                    </div>
                @endforeach
            </section>
        @endif
    @endforeach
</main>

<div class="barra">
    <button class="btn btn-secundario" id="btnMiPedido"><i class="fas fa-receipt"></i> Mi pedido<span id="puntoPedido"></span></button>
    <button class="btn btn-primario" id="btnCarrito" disabled><i class="fas fa-shopping-basket"></i> <span id="txtCarrito">Carrito vacío</span></button>
</div>

<!-- Carrito: platos aún no enviados -->
<div class="hoja-fondo" data-cerrar></div>
<div class="hoja" id="hojaCarrito" role="dialog" aria-label="Carrito">
    <button class="cerrar" data-cerrar aria-label="Cerrar"><i class="fas fa-times"></i></button>
    <h3>Tu carrito</h3>
    <p class="aviso">Revisa antes de enviar. Puedes agregar una nota (ej.: sin cebolla).</p>
    <div id="listaCarrito"></div>
    <div class="total"><span>Total a enviar</span><span id="totalCarrito">S/ 0.00</span></div>
    <button class="btn btn-primario" style="width:100%;padding:14px" id="btnEnviar"><i class="fas fa-paper-plane"></i> Enviar pedido a cocina</button>
</div>

<!-- Pedido ya enviado, con su estado -->
<div class="hoja" id="hojaPedido" role="dialog" aria-label="Mi pedido">
    <button class="cerrar" data-cerrar aria-label="Cerrar"><i class="fas fa-times"></i></button>
    <h3>Mi pedido · Mesa {{ $mesa->IdMesa }}</h3>
    <div id="contenidoPedido"><p class="vacio">Aún no has enviado ningún pedido.</p></div>
</div>

<div class="toast" id="toast"></div>

<script>
(function () {
    const PLATOS = @json($platos->filter(fn ($p) => $p->Disponible)->mapWithKeys(fn ($p) => [$p->IdPlato => ['nombre' => $p->NombrePlato, 'precio' => (float) $p->PrecioPlato]]));
    const BASE = @json(url('/m/' . $token));
    const CSRF = document.querySelector('meta[name="csrf-token"]').content;
    const ESTADOS = {
        pendiente:  { txt: 'Pendiente',      icono: 'fa-clock',          desc: 'Tu pedido llegó a cocina. Aún puedes cambiar cantidades o quitar platos.' },
        en_proceso: { txt: 'En preparación', icono: 'fa-fire',           desc: 'La cocina está preparando tu pedido. Ya no puedes quitar platos, pero sí agregar más.' },
        listo:      { txt: 'Listo',          icono: 'fa-bell',           desc: '¡Tu pedido está listo! En un momento lo llevan a tu mesa.' },
        entregado:  { txt: 'Entregado',      icono: 'fa-check-circle',   desc: '¡Buen provecho! Si deseas algo más, agrégalo desde la carta.' },
    };

    let carrito = JSON.parse(sessionStorage.getItem('carrito-' + BASE) || '{}'); // {IdPlato: {cantidad, nota}}
    // Si un plato del carrito se agotó desde la última visita, se retira.
    Object.keys(carrito).forEach(id => { if (!PLATOS[id]) delete carrito[id]; });
    let pedido = null;
    let estadoAnterior = null;

    const $ = (id) => document.getElementById(id);
    const soles = (n) => 'S/ ' + Number(n).toFixed(2);
    const el = (tag, attrs = {}, ...hijos) => {
        const e = document.createElement(tag);
        for (const [k, v] of Object.entries(attrs)) {
            if (k === 'class') e.className = v; else if (k.startsWith('on')) e.addEventListener(k.slice(2), v); else e.setAttribute(k, v);
        }
        hijos.flat().forEach(h => e.append(h instanceof Node ? h : document.createTextNode(h ?? '')));
        return e;
    };
    const icono = (clase) => el('i', { class: 'fas ' + clase });

    function toast(msg) {
        const t = $('toast'); t.textContent = msg; t.style.display = 'block';
        clearTimeout(t._h); t._h = setTimeout(() => t.style.display = 'none', 3200);
    }

    function guardar() { sessionStorage.setItem('carrito-' + BASE, JSON.stringify(carrito)); }

    async function api(metodo, ruta, cuerpo) {
        const r = await fetch(BASE + ruta, {
            method: metodo,
            headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
            body: cuerpo ? JSON.stringify(cuerpo) : undefined,
        });
        let data = {};
        try { data = await r.json(); } catch (e) {}
        if (r.status === 419) { toast('La página expiró. Recargando…'); setTimeout(() => location.reload(), 1200); throw new Error('csrf'); }
        if (r.status === 429) { toast('Demasiadas solicitudes. Espera un momento.'); throw new Error('throttle'); }
        if (!r.ok) { if (data.pedido !== undefined) pintarPedido(data.pedido); toast(data.message || 'No se pudo completar la acción.'); throw new Error('http'); }
        return data;
    }

    // ---------- Carrito ----------
    function pintarCarrito() {
        const ids = Object.keys(carrito);
        const cant = ids.reduce((a, id) => a + carrito[id].cantidad, 0);
        const total = ids.reduce((a, id) => a + carrito[id].cantidad * (PLATOS[id]?.precio || 0), 0);
        $('btnCarrito').disabled = cant === 0;
        $('txtCarrito').textContent = cant ? `Ver carrito (${cant}) · ${soles(total)}` : 'Carrito vacío';
        $('totalCarrito').textContent = soles(total);

        const lista = $('listaCarrito'); lista.replaceChildren();
        if (!ids.length) { lista.append(el('p', { class: 'vacio' }, 'Tu carrito está vacío.')); return; }
        ids.forEach(id => {
            const it = carrito[id]; const p = PLATOS[id]; if (!p) return;
            const nota = el('input', { type: 'text', maxlength: '150', placeholder: 'Nota para cocina (opcional)' });
            nota.value = it.nota || '';
            nota.addEventListener('input', () => { it.nota = nota.value; guardar(); });
            lista.append(el('div', { class: 'linea' },
                el('div', { class: 'fila' },
                    el('span', { class: 'nombre' }, p.nombre),
                    el('div', { class: 'contador' },
                        el('button', { 'aria-label': 'Menos', onclick: () => cambiarCarrito(id, -1) }, '−'),
                        el('span', {}, String(it.cantidad)),
                        el('button', { 'aria-label': 'Más', onclick: () => cambiarCarrito(id, 1) }, '+')),
                    el('span', { class: 'sub' }, soles(it.cantidad * p.precio))),
                nota));
        });
    }

    function cambiarCarrito(id, delta) {
        if (!carrito[id]) carrito[id] = { cantidad: 0, nota: '' };
        carrito[id].cantidad = Math.min(20, carrito[id].cantidad + delta);
        if (carrito[id].cantidad <= 0) delete carrito[id];
        guardar(); pintarCarrito();
    }

    document.querySelectorAll('[data-agregar]').forEach(b => b.addEventListener('click', () => {
        const id = b.dataset.agregar; cambiarCarrito(id, 1);
        toast('Agregado: ' + PLATOS[id].nombre);
    }));

    $('btnEnviar').addEventListener('click', async () => {
        const items = Object.entries(carrito).map(([id, it]) => ({ IdPlato: Number(id), Cantidad: it.cantidad, Nota: (it.nota || '').trim() || null }));
        if (!items.length) return;
        const b = $('btnEnviar'); b.disabled = true;
        try {
            const data = await api('POST', '/pedido', { items });
            carrito = {}; guardar(); pintarCarrito(); pintarPedido(data.pedido);
            cerrarHojas(); abrir('hojaPedido');
            toast('¡Pedido enviado a cocina!');
        } catch (e) {} finally { b.disabled = false; }
    });

    // ---------- Pedido enviado ----------
    function pintarPedido(p) {
        pedido = p;
        const cont = $('contenidoPedido'); cont.replaceChildren();
        $('puntoPedido').className = p ? 'punto' : '';
        if (!p || !p.items.length) { cont.append(el('p', { class: 'vacio' }, 'Aún no has enviado ningún pedido.')); return; }

        const e = ESTADOS[p.estado] || ESTADOS.pendiente;
        cont.append(el('div', { class: 'estado-pedido' }, icono(e.icono),
            el('div', {}, el('strong', {}, e.txt), el('p', { class: 'aviso' }, e.desc))));

        p.items.forEach(it => {
            const est = ESTADOS[it.estado] || ESTADOS.pendiente;
            const fila = el('div', { class: 'fila' }, el('span', { class: 'nombre' }, it.plato));
            if (it.editable) {
                fila.append(el('div', { class: 'contador' },
                    el('button', { 'aria-label': 'Menos', onclick: () => it.cantidad > 1 ? cambiarEnviado(it.id, it.cantidad - 1) : quitarEnviado(it) }, '−'),
                    el('span', {}, String(it.cantidad)),
                    el('button', { 'aria-label': 'Más', onclick: () => cambiarEnviado(it.id, it.cantidad + 1) }, '+')),
                    el('button', { class: 'quitar', 'aria-label': 'Quitar', onclick: () => quitarEnviado(it) }, icono('fa-trash-alt')));
            } else {
                fila.append(el('span', {}, '× ' + it.cantidad));
            }
            fila.append(el('span', { class: 'sub' }, soles(it.subtotal)));
            cont.append(el('div', { class: 'linea' }, fila,
                el('div', { class: 'nota' }, el('span', { class: 'badge b-' + it.estado }, est.txt), it.nota ? '  · ' + it.nota : '')));
        });
        cont.append(el('div', { class: 'total' }, el('span', {}, 'Total de la mesa'), el('span', {}, soles(p.total))));
        cont.append(el('p', { class: 'aviso' }, '¿Deseas algo más? Cierra esta ventana, agrega platos y envíalos: se suman a este pedido.'));

        if (estadoAnterior && estadoAnterior !== p.estado) {
            toast('Tu pedido: ' + e.txt);
            if (navigator.vibrate) navigator.vibrate(200);
        }
        estadoAnterior = p.estado;
    }

    async function cambiarEnviado(id, cantidad) {
        if (cantidad > 20) return;
        try { pintarPedido((await api('PATCH', '/pedido/item/' + id, { Cantidad: cantidad })).pedido); } catch (e) {}
    }
    async function quitarEnviado(it) {
        if (!confirm('¿Quitar "' + it.plato + '" del pedido?')) return;
        try { pintarPedido((await api('DELETE', '/pedido/item/' + it.id)).pedido); toast('Plato quitado'); } catch (e) {}
    }

    async function refrescar() {
        if (document.hidden) return;
        try { const d = await api('GET', '/pedido'); pintarPedido(d.pedido); } catch (e) {}
    }

    // ---------- Hojas ----------
    function abrir(id) { $(id).classList.add('abierta'); document.querySelector('.hoja-fondo').classList.add('abierta'); }
    function cerrarHojas() { document.querySelectorAll('.hoja, .hoja-fondo').forEach(h => h.classList.remove('abierta')); }
    document.querySelectorAll('[data-cerrar]').forEach(b => b.addEventListener('click', cerrarHojas));
    $('btnCarrito').addEventListener('click', () => { pintarCarrito(); abrir('hojaCarrito'); });
    $('btnMiPedido').addEventListener('click', () => { refrescar(); abrir('hojaPedido'); });

    // Categoría activa al hacer scroll
    const enlaces = [...document.querySelectorAll('#cats a')];
    const obs = new IntersectionObserver(ents => ents.forEach(en => {
        if (en.isIntersecting) enlaces.forEach(a => a.classList.toggle('activa', a.getAttribute('href') === '#' + en.target.id));
    }), { rootMargin: '-60px 0px -70% 0px' });
    document.querySelectorAll('main section').forEach(s => obs.observe(s));

    pintarCarrito();
    refrescar();
    setInterval(refrescar, 8000);
    document.addEventListener('visibilitychange', refrescar);
})();
</script>
</body>
</html>
