<!-- Creando el modal CrearIngreso -->
<div class="modal fade" id="CrearIngreso" tabindex="-1" aria-labelledby="CrearIngresoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            <!-- Header moderno con gradiente anaranjado y controles de minimizar/cerrar -->
            <div class="modal-header px-4 py-3 border-bottom-0 text-white" style="background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-2 bg-white bg-opacity-10 text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fa fa-cart-plus fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title text-white fw-bold m-0" id="CrearIngresoLabel">Registrar Nuevo Ingreso de Stock</h5>
                        <p class="text-white text-opacity-75 small m-0">Agrega productos al inventario y detalla costos unitarios</p>
                    </div>
                </div>
                <!-- Controles del Header: Minimizar y Cerrar -->
                <div class="d-flex align-items-center gap-2">

                    <button type="button" class="btn-close btn-close-white shadow-none m-0" data-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <form action="{{ route('ingresos.store') }}" method="POST" class="needs-validation" novalidate>
                @csrf
                <!-- Contenedor colapsable -->
                <div class="collapse show" id="modalIngresoCollapse">
                    <div class="modal-body p-4 bg-light">

                        <!-- Panel de Datos e Identidad -->
                        <div class="bg-white p-4 rounded-4 shadow-sm border border-secondary border-opacity-10 mb-4">

                            <!-- Logo horizontal legible -->
                            <div class="text-center mb-4 pb-3 border-bottom border-secondary border-opacity-10">
                                <div class="px-3 py-2 d-inline-block bg-white rounded-3 shadow-sm border border-secondary border-opacity-10">
                                    <img src="{{ asset('vendor/adminlte/dist/img/restaurant-venjav-logo.png') }}" alt="Restaurant Management System by VENJAV TECH" style="max-width: 200px; width: 100%; height: auto; object-fit: contain;">
                                </div>
                            </div>

                            <div class="row g-3 align-items-end">
                                <!-- Elegir Producto -->
                                <div class="col-md-5">
                                    <label for="id_producto" class="form-label fw-semibold text-dark small mb-1">Producto <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-muted px-3"><i class="fa fa-tag"></i></span>
                                        <select class="form-select border-start-0 ps-0 shadow-none bg-light" id="id_producto" name="IdProducto" required>
                                            <option value="" selected disabled data-unidad="">Seleccionar producto...</option>
                                            @foreach ($product as $di)
                                                <option value="{{ $di->IdProducto }}" data-unidad="{{ $di->DescripcionUM ?? 'Unidad' }}">{{ $di->NombreProducto }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Cantidad con indicador dinámico de Unidad de Medida al costado -->
                                <div class="col-md-3">
                                    <label for="cantidad" class="form-label fw-semibold text-dark small mb-1">Cantidad <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-muted px-2"><i class="fa fa-cubes"></i></span>
                                        <input type="number" min="1" class="form-control border-start-0 ps-0 shadow-none bg-light" id="cantidad" name="Cantidad" placeholder="Ej. 10">
                                        <span class="input-group-text bg-white text-secondary fw-bold px-2 border-start-0" id="unidadMedidaLabel" style="font-size: 0.75rem; min-width: 65px; justify-content: center;">Medida</span>
                                    </div>
                                </div>

                                <!-- Costo Unitario -->
                                <div class="col-md-3">
                                    <label for="costo_unitario" class="form-label fw-semibold text-dark small mb-1">Costo Unitario (S/.) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-muted px-3"><i class="fa fa-dollar-sign"></i></span>
                                        <input type="number" min="0.01" step="0.01" class="form-control border-start-0 ps-0 shadow-none bg-light" id="costo_unitario" name="CostoUnitario" placeholder="0.00">
                                    </div>
                                </div>

                                <!-- Botón Agregar Detalle -->
                                <div class="col-md-1 text-md-end mt-3 mt-md-0">
                                    <button type="button" class="btn text-white w-100 py-2 d-flex align-items-center justify-content-center shadow-sm" id="agregar" title="Agregar detalle" style="background-color: #10B981; border-color: #10B981;">
                                        <i class="fa fa-plus fs-5"></i>
                                    </button>
                                </div>
                            </div>

                        </div>

                        <!-- Panel de Tabla de Detalles -->
                        <div class="bg-white p-4 rounded-4 shadow-sm border border-secondary border-opacity-10">
                            <h6 class="fw-bold text-dark mb-3"><i class="fa fa-list-alt me-2 text-secondary"></i> Detalle de Artículos Agregados</h6>

                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0" id="tblDetalles">
                                    <thead class="text-uppercase text-white" style="background-color: #EA580C; font-size: 0.75rem; letter-spacing: 0.5px;">
                                        <tr>
                                            <th scope="col" class="py-3 px-3" style="width: 8%;">Opc.</th>
                                            <th scope="col" class="py-3 px-3">Producto</th>
                                            <th scope="col" class="py-3 px-3">Cantidad</th>
                                            <th scope="col" class="py-3 px-3">Costo Unitario</th>
                                            <th scope="col" class="py-3 px-3 text-end">Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Filas dinámicas añadidas por JS -->
                                    </tbody>
                                    <tfoot>
                                        <tr class="border-top border-secondary border-opacity-25 bg-light">
                                            <th colspan="4" class="text-end py-3 text-dark fw-bold">TOTAL A PAGAR:</th>
                                            <th class="text-end py-3 text-success fw-bold fs-5">
                                                <span id="total_pagar_html">S/. 0.00</span>
                                                <input type="hidden" id="total_pagar" name="total_pagar">
                                            </th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>

                    </div>

                    <!-- Footer del Modal -->
                    <div class="modal-footer bg-white px-4 py-3 border-top border-secondary border-opacity-10 d-flex justify-content-between align-items-center">
                        <button type="button" class="btn btn-light px-4 py-2 rounded-3 text-secondary fw-semibold border" data-dismiss="modal">
                            Cancelar
                        </button>

                        <!-- Botón Registrar (Oculto hasta que total > 0) -->
                        <div id="guardar" style="display: none;">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <button type="submit" class="btn text-white px-4 py-2 rounded-3 fw-semibold shadow-sm transition-all" id="btnGuardar" style="background-color: #EA580C; border-color: #EA580C;">
                                <i class="fa fa-save me-1"></i> Registrar Ingreso
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@section('js')
<script type="text/javascript">
    $(document).ready(function(){
        // Actualizar etiqueta de unidad de medida al cambiar de producto
        $('#id_producto').change(function(){
            var unidad = $(this).find(':selected').data('unidad');
            if(unidad) {
                $('#unidadMedidaLabel').text(unidad);
            } else {
                $('#unidadMedidaLabel').text('Medida');
            }
        });

        $('#agregar').click(()=>{
            agregar();
        });
    });

    var cont = 0;
    var total = 0;
    var subtotal = [];

    $("#guardar").hide();

    function agregar(){
        var id_producto = $("#id_producto").val();
        var producto = $("#id_producto option:selected").text();
        var cantidad = $("#cantidad").val();
        var costo_unitario = $("#costo_unitario").val();
        var unidad = $("#id_producto option:selected").data('unidad') || '';

        if(id_producto != "" && cantidad != "" && cantidad > 0 && costo_unitario != ""){
            subtotal[cont] = cantidad * costo_unitario;
            total = total + subtotal[cont];

            var fila = '<tr class="selected border-bottom border-light" id="fila'+cont+'">' +
                '<td><button type="button" class="btn btn-outline-danger btn-sm rounded-3 px-2 py-1" onclick="eliminar('+cont+');" title="Eliminar fila"><i class="fa fa-times"></i></button></td>' +
                '<td><input type="hidden" name="producto[]" value="'+id_producto+' '+cantidad+' '+costo_unitario+'"><span class="fw-semibold text-dark">'+producto+'</span></td>' +
                '<td><span class="badge bg-light text-dark border px-2 py-1">'+cantidad+' <small class="text-muted fw-normal">'+unidad+'</small></span></td>' +
                '<td>S/. '+Number(costo_unitario).toFixed(2)+'</td>' +
                '<td class="text-end fw-bold text-success">S/. '+subtotal[cont].toFixed(2)+'</td>' +
            '</tr>';

            cont++;
            limpiar();
            totales();
            evaluar();
            $('#tblDetalles tbody').append(fila);

        } else {
            Swal.fire({
                icon: 'error',
                text: 'Rellene todos los campos del detalle de la compra correctamente.',
                confirmButtonColor: '#EA580C'
            });
        }
    }

    function limpiar(){
        $("#cantidad").val("");
        $("#costo_unitario").val("");
        $("#id_producto").prop('selectedIndex', 0);
        $('#unidadMedidaLabel').text('Medida');
    }

    function totales(){
        $("#total_pagar_html").html("S/. " + total.toFixed(2));
        $("#total_pagar").val(total.toFixed(2));
    }

    function evaluar(){
        if(total > 0){
            $("#guardar").show();
        } else {
            $("#guardar").hide();
        }
    }

    function eliminar(index){
        total = total - subtotal[index];
        $("#total_pagar_html").html("S/. " + total.toFixed(2));
        $("#total_pagar").val(total.toFixed(2));

        $("#fila" + index).remove();
        evaluar();
    }
</script>

<!-- Cargar SweetAlert2 desde CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('datos'))
<script>
    Swal.fire({
        title: '¡Éxito!',
        text: '{{ session('datos') }}',
        icon: 'success',
        confirmButtonText: 'Aceptar',
        confirmButtonColor: '#EA580C'
    });
</script>
@endif
@endsection
