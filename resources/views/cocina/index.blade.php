@extends('adminlte::page')

@section('title', 'Cocina')

@section('content_header')
@stop

@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between py-3">
        <div>
            <h3 class="font-weight-bold mb-0"><i class="fas fa-fire text-orange"></i> Pantalla de cocina</h3>
            <small class="text-muted">Los pedidos se ordenan por hora de llegada. Se actualiza sola cada 5 segundos.</small>
        </div>
        <div class="mt-2 mt-md-0">
            <span class="badge badge-light p-2 mr-2" id="ultimaAct">Cargando…</span>
            <button class="btn btn-outline-secondary btn-sm" id="btnSonido"><i class="fas fa-volume-mute"></i> Activar sonido</button>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
            <div class="col-cocina">
                <h5 class="titulo-col bg-warning"><i class="fas fa-clock"></i> Pendientes <span class="badge badge-light" id="n-pendiente">0</span></h5>
                <div id="col-pendiente"></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="col-cocina">
                <h5 class="titulo-col bg-primary"><i class="fas fa-fire"></i> En preparación <span class="badge badge-light" id="n-en_proceso">0</span></h5>
                <div id="col-en_proceso"></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="col-cocina">
                <h5 class="titulo-col bg-success"><i class="fas fa-bell"></i> Listos para servir <span class="badge badge-light" id="n-listo">0</span></h5>
                <div id="col-listo"></div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .col-cocina { background: #f4f6f9; border-radius: 12px; padding: 10px; min-height: 60vh; margin-bottom: 16px; }
        .titulo-col { color: #fff; border-radius: 8px; padding: 10px 12px; font-size: 1rem; font-weight: 700; margin-bottom: 10px; }
        .titulo-col.bg-warning { color: #1f2937; }
        .ped { background: #fff; border-radius: 10px; box-shadow: 0 1px 3px rgba(0,0,0,.08); padding: 12px; margin-bottom: 10px; border-left: 5px solid #d1d5db; }
        .ped.pendiente { border-left-color: #f59e0b; }
        .ped.en_proceso { border-left-color: #2563eb; }
        .ped.listo { border-left-color: #10b981; }
        .ped.nuevo { animation: destello 1.2s ease 3; }
        @keyframes destello { 50% { box-shadow: 0 0 0 4px rgba(245,158,11,.5); } }
        .ped .cab { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
        .ped .mesa { font-size: 1.25rem; font-weight: 800; }
        .ped .tiempo { font-weight: 700; font-size: .9rem; }
        .ped .tiempo.tarde { color: #dc2626; }
        .ped ul { list-style: none; padding: 0; margin: 0 0 10px; }
        .ped li { padding: 5px 0; border-bottom: 1px dashed #e5e7eb; font-size: 1rem; }
        .ped li:last-child { border-bottom: 0; }
        .ped li .cant { font-weight: 800; margin-right: 6px; }
        .ped li .nota { display: block; font-size: .85rem; color: #b45309; font-style: italic; }
        .ped li.hecho { color: #9ca3af; }
        .ped .acciones { display: flex; gap: 6px; flex-wrap: wrap; }
        .ped .acciones .btn { flex: 1; font-weight: 700; }
        .vacio-col { text-align: center; color: #9ca3af; padding: 30px 0; }
    </style>
@stop

@section('js')
    <script>
    (function () {
        const URL_PEDIDOS = @json(route('cocina.pedidos'));
        const URL_ACCION = @json(url('cocina/pedidos')) + '/';
        const CSRF = @json(csrf_token());
        const COLUMNAS = ['pendiente', 'en_proceso', 'listo'];
        const MIN_TARDE = 20; // minutos para marcar en rojo

        let sonido = false, audioCtx = null, pendientesVistos = null, idsVistos = new Set();

        const el = (tag, attrs = {}, ...hijos) => {
            const e = document.createElement(tag);
            for (const [k, v] of Object.entries(attrs)) {
                if (k === 'class') e.className = v; else if (k.startsWith('on')) e.addEventListener(k.slice(2), v); else e.setAttribute(k, v);
            }
            hijos.flat().forEach(h => e.append(h instanceof Node ? h : document.createTextNode(h ?? '')));
            return e;
        };

        function beep() {
            if (!sonido || !audioCtx) return;
            [0, 0.25].forEach(t => {
                const o = audioCtx.createOscillator(), g = audioCtx.createGain();
                o.frequency.value = 880; o.connect(g); g.connect(audioCtx.destination);
                g.gain.setValueAtTime(0.25, audioCtx.currentTime + t);
                o.start(audioCtx.currentTime + t); o.stop(audioCtx.currentTime + t + 0.18);
            });
        }

        document.getElementById('btnSonido').addEventListener('click', function () {
            sonido = !sonido;
            if (sonido && !audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
            this.innerHTML = sonido ? '<i class="fas fa-volume-up"></i> Sonido activado' : '<i class="fas fa-volume-mute"></i> Activar sonido';
            this.className = 'btn btn-sm ' + (sonido ? 'btn-success' : 'btn-outline-secondary');
            if (sonido) beep();
        });

        function minutos(desde) { return Math.max(0, Math.floor((Date.now() - new Date(desde).getTime()) / 60000)); }

        function tarjeta(o, esNueva) {
            const hayNuevos = o.estado !== 'pendiente' && o.items.some(i => i.estado === 'pendiente');
            const min = minutos(o.creado);
            const lista = el('ul', {}, o.items.filter(i => i.estado !== 'entregado').map(i => el('li', { class: i.estado === 'listo' && o.estado !== 'listo' ? 'hecho' : '' },
                el('span', { class: 'cant' }, i.cantidad + '×'), i.plato,
                i.estado === 'pendiente' && o.estado !== 'pendiente' ? el('span', { class: 'badge badge-warning ml-1' }, 'NUEVO') : '',
                i.nota ? el('span', { class: 'nota' }, '» ' + i.nota) : '')));

            const acciones = el('div', { class: 'acciones' });
            const boton = (txt, clase, accion) => el('button', { class: 'btn btn-sm ' + clase, onclick: (ev) => accionar(o.id, accion, ev.currentTarget) }, txt);
            if (o.estado === 'pendiente') acciones.append(boton('Empezar', 'btn-primary', 'iniciar'));
            if (hayNuevos) acciones.append(boton('Aceptar nuevos', 'btn-warning', 'iniciar'));
            if (o.estado === 'en_proceso') acciones.append(boton('Listo', 'btn-success', 'listo'));
            if (o.estado === 'listo') acciones.append(boton('Entregado', 'btn-secondary', 'entregado'));

            return el('div', { class: 'ped ' + o.estado + (esNueva || hayNuevos ? ' nuevo' : '') },
                el('div', { class: 'cab' },
                    el('span', { class: 'mesa' }, 'Mesa ' + o.mesa),
                    el('span', {},
                        el('span', { class: 'badge ' + (o.origen === 'qr' ? 'badge-info' : 'badge-secondary') + ' mr-1' }, o.origen === 'qr' ? 'QR' : 'Mozo'),
                        el('span', { class: 'tiempo' + (min >= MIN_TARDE && o.estado !== 'listo' ? ' tarde' : '') }, min + ' min'))),
                el('small', { class: 'text-muted d-block mb-2' }, 'Orden #' + o.id + ' · ' + new Date(o.creado).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })),
                lista, acciones);
        }

        function pintar(ordenes) {
            COLUMNAS.forEach(c => {
                const cont = document.getElementById('col-' + c);
                const lista = ordenes.filter(o => o.estado === c);
                cont.replaceChildren(...(lista.length ? lista.map(o => tarjeta(o, pendientesVistos !== null && !idsVistos.has(o.id))) : [el('div', { class: 'vacio-col' }, 'Sin pedidos')]));
                document.getElementById('n-' + c).textContent = lista.length;
            });

            // Aviso sonoro cuando llegan platos nuevos
            const pendientes = ordenes.reduce((a, o) => a + o.items.filter(i => i.estado === 'pendiente').length, 0);
            if (pendientesVistos !== null && pendientes > pendientesVistos) {
                beep();
                document.title = '🔔 Nuevo pedido · Cocina';
                setTimeout(() => document.title = 'Cocina', 4000);
            }
            pendientesVistos = pendientes;
            idsVistos = new Set(ordenes.map(o => o.id));
        }

        async function cargar() {
            try {
                const r = await fetch(URL_PEDIDOS, { headers: { 'Accept': 'application/json' } });
                if (r.status === 401 || r.status === 419) { location.reload(); return; }
                const d = await r.json();
                pintar(d.ordenes);
                document.getElementById('ultimaAct').textContent = 'Actualizado ' + new Date().toLocaleTimeString();
            } catch (e) {
                document.getElementById('ultimaAct').textContent = 'Sin conexión, reintentando…';
            }
        }

        async function accionar(id, accion, boton) {
            boton.disabled = true;
            try {
                const r = await fetch(URL_ACCION + id + '/estado', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF },
                    body: JSON.stringify({ accion }),
                });
                if (!r.ok) { const d = await r.json().catch(() => ({})); alert(d.message || 'No se pudo actualizar el pedido.'); }
            } finally { await cargar(); }
        }

        cargar();
        setInterval(cargar, 5000);
    })();
    </script>
@stop
