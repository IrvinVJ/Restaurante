<!-- Creando el modal CrearMesa estilizado -->
<div class="modal fade" id="CrearMesa" tabindex="-1" aria-labelledby="CrearMesaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            <!-- Header moderno con gradiente anaranjado corporativo -->
            <div class="modal-header px-4 py-3 border-bottom-0 text-white" style="background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-2 bg-white bg-opacity-10 text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fa fa-utensils fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title text-white fw-bold m-0" id="CrearMesaLabel">Nueva Mesa</h5>
                        <p class="text-white text-opacity-75 small m-0">Registra una nueva mesa disponible en el salón del restaurante</p>
                    </div>
                </div>
                <!-- Control de cierre -->
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn-close btn-close-white shadow-none m-0" data-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <form action="{{ route('mesas.store') }}" method="POST" class="needs-validation" novalidate>
                @csrf
                <div class="collapse show" id="modalBodyCollapseMesa">
                    <div class="modal-body p-4 bg-light">

                        <!-- Tarjeta contenedora de formulario estilo panel moderno -->
                        <div class="bg-white p-4 rounded-4 shadow-sm border border-secondary border-opacity-10">

                            <!-- Logo / Identidad visual horizontal y legible -->
                            <div class="text-center mb-4 pb-3 border-bottom border-secondary border-opacity-10">
                                <div class="px-3 py-2 d-inline-block bg-white rounded-3 shadow-sm border border-secondary border-opacity-10">
                                    <img src="{{ asset('vendor/adminlte/dist/img/restaurant-venjav-logo.png') }}"
                                         alt="Restaurant Management System by VENJAV TECH"
                                         style="max-width: 220px; width: 100%; height: auto; object-fit: contain;"
                                         onerror="this.src='{{ asset('vendor/adminlte/dist/img/mesa-restaurante.png') }}'">
                                </div>
                            </div>

                            <div class="row g-3">
                                <!-- Estado de Mesa -->
                                <div class="col-12">
                                    <label for="IdEstadoMesas" class="form-label fw-semibold text-dark small mb-1">Estado Inicial de la Mesa <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-muted px-3"><i class="fa fa-check-circle"></i></span>
                                        <select class="form-select form-control border-start-0 ps-0 shadow-none bg-light" name="IdEstadoMesas" id="IdEstadoMesas" required>
                                            @foreach ($est_mesa as $item)
                                                @if ($item->IdEstadoMesas == 1)
                                                    <option value="{{ $item->IdEstadoMesas }}" selected>{{ $item->DescripcionEstadoMesas }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-text text-muted small mt-1">
                                        <i class="fa fa-info-circle me-1"></i> Toda mesa nueva se registra inicialmente como disponible para atención.
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Footer del modal con botones funcionales -->
                    <div class="modal-footer bg-white px-4 py-3 border-top border-secondary border-opacity-10 d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light px-4 py-2 rounded-3 text-secondary fw-semibold border" data-dismiss="modal">
                            Cancelar
                        </button>
                        <button type="submit" class="btn text-white px-4 py-2 rounded-3 fw-semibold shadow-sm transition-all" id="btnGuardarMesa" style="background-color: #EA580C; border-color: #EA580C;">
                            <i class="fa fa-save me-1"></i> Guardar Mesa
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Estilos de enfoque corporativo */
    #CrearMesa .form-select:focus,
    #CrearMesa .form-control:focus {
        border-color: #EA580C !important;
        box-shadow: 0 0 0 0.2rem rgba(234, 88, 12, 0.15) !important;
        background-color: #ffffff !important;
    }
    #CrearMesa .input-group:focus-within .input-group-text {
        border-color: #EA580C !important;
        color: #EA580C !important;
    }
    #CrearMesa #btnGuardarMesa:hover {
        background-color: #C2410C !important;
        border-color: #C2410C !important;
    }
</style>
