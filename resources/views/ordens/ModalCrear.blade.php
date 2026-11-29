<!-- Modal Crear Orden Modernizado -->
<div class="modal fade" id="CrearOrden" tabindex="-1" aria-labelledby="CrearOrdenLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            <!-- Header moderno con gradiente anaranjado corporativo -->
            <div class="modal-header px-4 py-3 border-bottom-0 text-white" style="background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-2 bg-white bg-opacity-10 text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fa fa-clipboard-list fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title text-white fw-bold m-0" id="CrearOrdenLabel">Nueva Orden de Pedido</h5>
                        <p class="text-white text-opacity-75 small m-0">Registra un nuevo pedido asociando mesa y platillos</p>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn-close btn-close-white shadow-none m-0" data-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <form action="{{ route('ordens.store') }}" method="POST" class="needs-validation" novalidate>
                @csrf
                <div class="modal-body p-4 bg-light">

                    <!-- Tarjeta contenedora de formulario estilo panel moderno -->
                    <div class="bg-white p-4 rounded-4 shadow-sm border border-secondary border-opacity-10 mb-3">

                        <!-- Logo / Identidad visual horizontal y legible -->
                        <div class="text-center mb-4 pb-3 border-bottom border-secondary border-opacity-10">
                            <div class="px-3 py-2 d-inline-block bg-white rounded-3 shadow-sm border border-secondary border-opacity-10">
                                <img src="{{ asset('vendor/adminlte/dist/img/restaurant-venjav-logo.png') }}"
                                     alt="Restaurant Management System by VENJAV TECH"
                                     style="max-width: 200px; width: 100%; height: auto; object-fit: contain;"
                                     onerror="this.src='{{ asset('vendor/adminlte/dist/img/mesa-restaurante.png') }}'">
                            </div>
                        </div>

                        <div class="row g-3">
                            <!-- Mesa -->
                            <div class="col-md-6">
                                <label for="id_mesa" class="form-label fw-semibold text-dark small mb-1">Elija la Mesa <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted px-3"><i class="fa fa-utensils"></i></span>
                                    <select class="form-select border-start-0 ps-0 shadow-none bg-light" id="id_mesa" name="IdMesa" required>
                                        <option value="" selected disabled>Seleccionar mesa libre...</option>
                                        @foreach ($mesas as $m)
                                            @if ($m->IdEstadoMesas == 1)
                                                <option value="{{ $m->IdMesa }}">Mesa #{{ $m->IdMesa }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Estado de la Orden -->
                            <div class="col-md-6">
                                <label for="id_estado" class="form-label fw-semibold text-dark small mb-1">Estado de la Orden <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted px-3"><i class="fa fa-info-circle"></i></span>
                                    <select class="form-select border-start-0 ps-0 shadow-none bg-light" id="id_estado" name="IdEstadoOrdens" required>
                                        @foreach ($est_o as $eo)
                                            @if ($eo->IdEstadoOrdens == 1)
                                                <option value="{{ $eo->IdEstadoOrdens }}" selected>{{ $eo->DescripcionEstadoOrdens }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Plato -->
                            <div class="col-md-7">
                                <label for="id_plato" class="form-label fw-semibold text-dark small mb-1">Seleccione el Plato <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted px-3"><i class="fa fa-concierge-bell"></i></span>
                                    <select class="form-select border-start-0 ps-0 shadow-none bg-light" id="id_plato" name="IdPlato">
                                        <option value="" selected disabled>Seleccione un plato del menú...</option>
                                        @foreach ($platos as $p)
                                            <option value="{{ $p->IdPlato }}" @disabled(!$p->Disponible)>{{ $p->NombrePlato }}{{ $p->Disponible ? '' : ' (agotado)' }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- Cantidad -->
                            <div class="col-md-3">
                                <label for="cantidad" class="form-label fw-semibold text-dark small mb-1">Cantidad <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0 text-muted px-3"><i class="fa fa-sort-numeric-up"></i></span>
                                    <input type="number" min="1" class="form-control border-start-0 ps-0 shadow-none bg-light" id="cantidad" name="Cantidad" placeholder="Ej. 2">
                                </div>
                            </div>

                            <!-- Botón Agregar -->
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="button" class="btn text-white w-100 py-2 fw-semibold shadow-sm" id="agregar" style="background-color: #198754; border-color: #198754;">
                                    <i class="fa fa-plus me-1"></i> Agregar
                                </button>
                            </div>

                            <!-- Tabla de Detalles Dinámicos -->
                            <div class="col-12 mt-4">
                                <label class="form-label fw-semibold text-dark small mb-2">Detalle de Platos en la Orden:</label>
                                <div class="table-responsive rounded-3 border border-secondary border-opacity-10 bg-white">
                                    <table class="table table-hover align-middle mb-0" id="tblDetalles">
                                        <thead class="text-uppercase text-white" style="background-color: #1E293B; font-size: 0.75rem; letter-spacing: 0.5px;">
                                            <tr>
                                                <th class="py-2 px-3 text-center" style="width: 15%;">Acción</th>
                                                <th class="py-2 px-3">Plato</th>
                                                <th class="py-2 px-3 text-center" style="width: 25%;">Cantidad</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Filas añadidas dinámicamente vía JavaScript -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

                <!-- Footer del modal -->
                <div class="modal-footer bg-white px-4 py-3 border-top border-secondary border-opacity-10 d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-light px-4 py-2 rounded-3 text-secondary fw-semibold border" data-dismiss="modal">
                        Cancelar
                    </button>
                    <button type="submit" class="btn text-white px-4 py-2 rounded-3 shadow-sm fw-semibold" id="btnGuardar" style="background-color: #EA580C; border-color: #EA580C;">
                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                        <i class="fa fa-save me-1"></i> Registrar Orden
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@section('js')
@parent
<script type="text/javascript">
    $(document).ready(function(){
        $('#agregar').click(()=>{
            agregar();
        });
    });

    var cont = 0;

    function agregar(){
        var id_mesa = $("#id_mesa option:selected").val();
        var id_estado = $("#id_estado option:selected").text();
        var plat = $("#id_plato option:selected").text();
        var plato = $("#id_plato option:selected").val();
        var cantidad = $("#cantidad").val();

        if(id_mesa != "" && id_estado != "" && plato != "" && cantidad != "" && cantidad > 0){
            var fila = '<tr class="selected border-bottom border-light" id="fila'+cont+'">' +
                       '<td class="text-center py-2"><button type="button" class="btn btn-sm btn-outline-danger px-2 py-1 rounded-2" onclick="eliminar('+cont+');"><i class="fa fa-times"></i></button></td>' +
                       '<td class="py-2 fw-semibold text-dark"><input type="hidden" name="plato[]" value="'+cantidad+' '+plato+' '+id_mesa+'">'+plat+'</td>' +
                       '<td class="text-center py-2"><span class="badge bg-light text-dark border px-2 py-1">'+cantidad+' unids.</span></td>' +
                       '</tr>';
            cont++;
            limpiar();
            $('#tblDetalles tbody').append(fila);
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Campos incompletos',
                text: 'Rellene todos los campos del detalle del plato y asegúrese de ingresar una cantidad válida.',
                confirmButtonColor: '#EA580C'
            });
        }
    }

    function limpiar(){
        $("#cantidad").val("");
        $("#id_plato").prop('selectedIndex', 0);
    }

    function eliminar(index){
        $("#fila" + index).remove();
    }
</script>
@endsection

<style>
    /* Estilos corporativos para los inputs y selects del modal */
    #CrearOrden .form-control:focus,
    #CrearOrden .form-select:focus {
        border-color: #EA580C !important;
        box-shadow: 0 0 0 0.2rem rgba(234, 88, 12, 0.15) !important;
        background-color: #ffffff !important;
    }
    #CrearOrden .input-group:focus-within .input-group-text {
        border-color: #EA580C !important;
        color: #EA580C !important;
    }
    #CrearOrden #btnGuardar:hover {
        background-color: #C2410C !important;
        border-color: #C2410C !important;
    }
</style>

