
@extends('adminlte::page')

@section('title', 'Editar Orden')

@section('content_header')
@stop

@section('content')
<section class="py-4">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h3 class="font-weight-bold text-dark mb-1">Editar Orden</h3>
            <p class="text-muted mb-0">Modifica los platos, cantidades y estado del pedido.</p>
        </div>

        <a href="{{ route('ordens.index') }}"
           class="btn btn-outline-secondary rounded-lg mt-3 mt-md-0">
            <i class="fa fa-arrow-left mr-1"></i> Volver a Órdenes
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-11">

            <form action="{{ route('ordens.update', $ordens->IdOrdens) }}"
                  method="POST" id="formOrden">

                @csrf
                @method('PUT')

                <input type="hidden" name="IdMesa" value="{{ $ordens->IdMesa }}">

                <div class="card border-0 shadow-sm rounded-lg">

                    <div class="card-header text-white py-3"
                         style="background: linear-gradient(135deg, #EA580C, #C2410C);">

                        <h5 class="mb-0 font-weight-bold">
                            <i class="fa fa-receipt mr-2"></i>
                            Información de la Orden N.° {{ $ordens->IdOrdens }}
                        </h5>

                    </div>

                    <div class="card-body p-4">

                        <div class="text-center mb-4">
                            <img src="{{ asset('vendor/adminlte/dist/img/restaurant-venjav-logo.png') }}"
                                 alt="Logo del restaurante"
                                 style="max-width: 190px; width: 100%;"
                                 onerror="this.src='{{ asset('vendor/adminlte/dist/img/mesa-restaurante.png') }}'">
                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Número de Orden</label>
                                <input type="text"
                                       class="form-control"
                                       value="{{ $ordens->IdOrdens }}"
                                       disabled>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Mesa</label>
                                <input type="text"
                                       class="form-control"
                                       value="{{ $ordens->IdMesa }}"
                                       disabled>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="font-weight-bold">Estado de la Orden</label>

                                <select name="IdEstadoOrdens"
                                        class="form-control"
                                        required>

                                    @foreach ($est_ordens as $estado)
                                        <option value="{{ $estado->IdEstadoOrdens }}"
                                            {{ $ordens->IdEstadoOrdens == $estado->IdEstadoOrdens ? 'selected' : '' }}>
                                            {{ $estado->DescripcionEstadoOrdens }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                        </div>

                        <hr>

                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3">

                            <div>
                                <h5 class="font-weight-bold text-dark mb-1">
                                    <i class="fa fa-utensils mr-2" style="color:#EA580C;"></i>
                                    Detalles de la Orden
                                </h5>
                                <small class="text-muted">
                                    @if ($puedeEditarDetalle)
                                        Agrega, modifica o elimina los platos del pedido.
                                    @else
                                        <i class="fa fa-lock mr-1"></i> Solo el mesero puede modificar los platos. Tú puedes cambiar el estado de la orden.
                                    @endif
                                </small>
                            </div>

                            @if ($puedeEditarDetalle)
                                <button type="button"
                                        id="btnAgregarPlato"
                                        class="btn btn-success mt-3 mt-md-0">
                                    <i class="fa fa-plus mr-1"></i> Agregar Plato
                                </button>
                            @endif

                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle"
                                   id="tablaDetalles">

                                <thead class="text-white"
                                       style="background-color:#EA580C;">
                                    <tr>
                                        <th style="min-width:220px;">Plato</th>
                                        <th style="min-width:110px;">Cantidad</th>
                                        <th style="min-width:140px;">Precio Unitario</th>
                                        <th style="min-width:140px;">Subtotal</th>
                                        <th class="text-center" style="width:80px;">Acción</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    @forelse ($detalle_o as $i => $item)

                                        <tr class="fila-detalle">

                                            <td>
                                                <input type="hidden"
                                                       name="detalles[{{ $i }}][IdDetalleOrdens]"
                                                       value="{{ $item->IdDetalleOrdens }}">

                                                <select name="detalles[{{ $i }}][IdPlato]"
                                                        class="form-control select-plato"
                                                        @disabled(!$puedeEditarDetalle)
                                                        required>

                                                    <option value="">Seleccione un plato</option>

                                                    @foreach ($platos as $plato)
                                                        <option value="{{ $plato->IdPlato }}"
                                                                data-precio="{{ $plato->PrecioPlato }}"
                                                            {{ $item->IdPlato == $plato->IdPlato ? 'selected' : '' }}>
                                                            {{ $plato->NombrePlato }}
                                                        </option>
                                                    @endforeach

                                                </select>
                                            </td>

                                            <td>
                                                <input type="number"
                                                       name="detalles[{{ $i }}][Cantidad]"
                                                       class="form-control cantidad-plato"
                                                       min="0.01"
                                                       step="0.01"
                                                       value="{{ $item->Cantidad }}"
                                                       @readonly(!$puedeEditarDetalle)
                                                       required>
                                            </td>

                                            <td>
                                                <input type="text"
                                                       class="form-control precio-plato"
                                                       value="{{ number_format($item->plato->PrecioPlato ?? 0, 2, '.', '') }}"
                                                       readonly>
                                            </td>

                                            <td>
                                                <input type="text"
                                                       class="form-control subtotal-plato font-weight-bold"
                                                       value="{{ number_format($item->CostoTotal, 2, '.', '') }}"
                                                       readonly>
                                            </td>

                                            <td class="text-center">
                                                @if ($puedeEditarDetalle)
                                                    <button type="button"
                                                            class="btn btn-danger btn-sm eliminar-plato"
                                                            title="Eliminar plato">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                @else
                                                    <i class="fa fa-lock text-muted" title="Solo el mesero puede modificar"></i>
                                                @endif
                                            </td>

                                        </tr>

                                    @empty

                                        <tr id="filaVacia">
                                            <td colspan="5" class="text-center text-muted py-4">
                                                No existen platos registrados en esta orden.
                                            </td>
                                        </tr>

                                    @endforelse

                                </tbody>

                                <tfoot>
                                    <tr style="background-color:#FFF7ED;">
                                        <th colspan="3" class="text-right">
                                            TOTAL A PAGAR:
                                        </th>
                                        <th colspan="2">
                                            <span id="totalOrden"
                                                  class="font-weight-bold"
                                                  style="color:#EA580C; font-size:1.2rem;">
                                                S/. {{ number_format($total, 2) }}
                                            </span>
                                        </th>
                                    </tr>
                                </tfoot>

                            </table>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger mt-3">
                                <strong>Revisa los siguientes errores:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                    </div>

                    <div class="card-footer bg-white d-flex justify-content-end">

                        <a href="{{ route('ordens.index') }}"
                           class="btn btn-secondary mr-2">
                            <i class="fa fa-times mr-1"></i> Cancelar
                        </a>

                        <button type="submit"
                                class="btn text-white"
                                style="background-color:#EA580C;">
                            <i class="fa fa-save mr-1"></i> Guardar Cambios
                        </button>

                    </div>

                </div>

            </form>

        </div>
    </div>

</section>
@stop

@section('css')
<link rel="stylesheet" href="/css/admin_custom.css">

<style>
    .table th,
    .table td {
        vertical-align: middle !important;
    }

    .table tbody tr:hover {
        background-color: rgba(234, 88, 12, 0.04);
    }

    .rounded-lg {
        border-radius: 12px !important;
    }

    .precio-plato,
    .subtotal-plato {
        background-color: #f8f9fa;
    }
</style>
@stop

@section('js')
<script>
$(document).ready(function () {

    let indice = {{ $detalle_o->count() }};

    // Datos de los platos disponibles.
    // (los agotados no se ofrecen para filas nuevas)
    const platos = @json(
        $platos->filter(fn ($plato) => $plato->Disponible)->map(function ($plato) {
            return [
                'IdPlato' => $plato->IdPlato,
                'NombrePlato' => $plato->NombrePlato,
                'PrecioPlato' => $plato->PrecioPlato
            ];
        })->values()
    );

    // Calcula el subtotal de una fila.
    function calcularFila(fila) {

        const select = fila.querySelector('.select-plato');
        const cantidad = parseFloat(
            fila.querySelector('.cantidad-plato').value
        ) || 0;

        const opcion = select.options[select.selectedIndex];

        const precio = opcion && opcion.dataset.precio
            ? parseFloat(opcion.dataset.precio)
            : 0;

        const subtotal = cantidad * precio;

        fila.querySelector('.precio-plato').value = precio.toFixed(2);

        fila.querySelector('.subtotal-plato').value =
            subtotal.toFixed(2);

        calcularTotal();
    }

    // Calcula el total de todos los platos.
    function calcularTotal() {

        let total = 0;

        document.querySelectorAll('.subtotal-plato').forEach(function (input) {
            total += parseFloat(input.value) || 0;
        });

        document.getElementById('totalOrden').textContent =
            'S/. ' + total.toFixed(2);
    }

    // Agrega una fila nueva.
    function agregarPlato() {

        const tbody = document.querySelector('#tablaDetalles tbody');

        const filaVacia = document.getElementById('filaVacia');

        if (filaVacia) {
            filaVacia.remove();
        }

        const fila = document.createElement('tr');
        fila.classList.add('fila-detalle');

        // Select de platos.
        const select = document.createElement('select');
        select.className = 'form-control select-plato';
        select.name = `detalles[${indice}][IdPlato]`;
        select.required = true;

        const opcionInicial = new Option('Seleccione un plato', '');
        select.add(opcionInicial);

        platos.forEach(function (plato) {

            const opcion = new Option(
                plato.NombrePlato,
                plato.IdPlato
            );

            opcion.dataset.precio = plato.PrecioPlato;

            select.add(opcion);
        });

        // Construimos la fila.
        const tdPlato = document.createElement('td');
        tdPlato.appendChild(select);

        const tdCantidad = document.createElement('td');
        tdCantidad.innerHTML = `
            <input type="number"
                   name="detalles[${indice}][Cantidad]"
                   class="form-control cantidad-plato"
                   min="0.01"
                   step="0.01"
                   value="1"
                   required>
        `;

        const tdPrecio = document.createElement('td');
        tdPrecio.innerHTML = `
            <input type="text"
                   class="form-control precio-plato"
                   value="0.00"
                   readonly>
        `;

        const tdSubtotal = document.createElement('td');
        tdSubtotal.innerHTML = `
            <input type="text"
                   class="form-control subtotal-plato font-weight-bold"
                   value="0.00"
                   readonly>
        `;

        const tdAccion = document.createElement('td');
        tdAccion.className = 'text-center';
        tdAccion.innerHTML = `
            <button type="button"
                    class="btn btn-danger btn-sm eliminar-plato">
                <i class="fa fa-trash"></i>
            </button>
        `;

        fila.appendChild(tdPlato);
        fila.appendChild(tdCantidad);
        fila.appendChild(tdPrecio);
        fila.appendChild(tdSubtotal);
        fila.appendChild(tdAccion);

        tbody.appendChild(fila);

        indice++;

        calcularFila(fila);
    }

    // Agregar plato.
    $('#btnAgregarPlato').on('click', function () {
        agregarPlato();
    });

    // Cambiar plato o cantidad.
    $(document).on(
        'change input',
        '.select-plato, .cantidad-plato',
        function () {
            calcularFila(this.closest('tr'));
        }
    );

    // Eliminar plato.
    $(document).on('click', '.eliminar-plato', function () {

        $(this).closest('tr').remove();

        calcularTotal();

        // Si no quedan filas, mostramos el mensaje.
        if ($('#tablaDetalles tbody .fila-detalle').length === 0) {

            $('#tablaDetalles tbody').html(`
                <tr id="filaVacia">
                    <td colspan="5"
                        class="text-center text-muted py-4">
                        No existen platos registrados en esta orden.
                    </td>
                </tr>
            `);
        }
    });

    // Inicializar los importes.
    document.querySelectorAll('.fila-detalle').forEach(function (fila) {
        calcularFila(fila);
    });

});
</script>
@stop
