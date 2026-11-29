<!-- Creando el modal CrearPlato estilizado -->
<div class="modal fade" id="CrearPlato" tabindex="-1" aria-labelledby="CrearPlatoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            <!-- Header moderno con gradiente anaranjado corporativo -->
            <div class="modal-header px-4 py-3 border-bottom-0 text-white" style="background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-2 bg-white bg-opacity-10 text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fa fa-utensils fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title text-white fw-bold m-0" id="CrearPlatoLabel">Nuevo Plato</h5>
                        <p class="text-white text-opacity-75 small m-0">Registra un nuevo plato en el catálogo del restaurante</p>
                    </div>
                </div>
                <!-- Control de cierre -->
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn-close btn-close-white shadow-none m-0" data-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <form action="{{ route('platos.store') }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                @csrf
                <div class="collapse show" id="modalBodyCollapse">
                    <div class="modal-body p-4 bg-light">

                        <!-- Tarjeta contenedora de formulario estilo panel moderno -->
                        <div class="bg-white p-4 rounded-4 shadow-sm border border-secondary border-opacity-10">

                            <!-- Logo / Identidad visual horizontal y legible -->
                            <div class="text-center mb-4 pb-3 border-bottom border-secondary border-opacity-10">
                                <div class="px-3 py-2 d-inline-block bg-white rounded-3 shadow-sm border border-secondary border-opacity-10">
                                    <img src="{{ asset('vendor/adminlte/dist/img/restaurant-venjav-logo.png') }}" alt="Restaurant Management System by VENJAV TECH" style="max-width: 220px; width: 100%; height: auto; object-fit: contain;">
                                </div>
                            </div>

                            <div class="row g-3">
                                <!-- Nombre del Plato -->
                                <div class="col-12">
                                    <label for="NombrePlato" class="form-label fw-semibold text-dark small mb-1">Nombre del Plato <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-muted px-3"><i class="fa fa-signature"></i></span>
                                        <input type="text" class="form-control border-start-0 ps-0 shadow-none bg-light" name="NombrePlato" id="NombrePlato" placeholder="Ej. Lomo Saltado Especial" required autocomplete="off">
                                    </div>
                                    <div class="invalid-feedback">Por favor ingrese el nombre del plato.</div>
                                </div>

                                <!-- Precio del Plato -->
                                <div class="col-md-6">
                                    <label for="PrecioPlato" class="form-label fw-semibold text-dark small mb-1">Precio Unitario (S/.) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-muted px-3">S/.</span>
                                        <input type="number" min="0.01" step="0.01" class="form-control border-start-0 ps-0 shadow-none bg-light" name="PrecioPlato" id="PrecioPlato" placeholder="0.00" required>
                                    </div>
                                    <div class="invalid-feedback">Ingrese un precio válido.</div>
                                </div>

                                <!-- Categoría del Plato -->
                                <div class="col-md-6">
                                    <label for="IdCategoriaPlatos" class="form-label fw-semibold text-dark small mb-1">Categoría del Plato <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-muted px-3"><i class="fa fa-list"></i></span>
                                        <select class="form-select border-start-0 ps-0 shadow-none bg-light" name="IdCategoriaPlatos" id="IdCategoriaPlatos" required>
                                            <option value="" selected disabled>Seleccionar categoría...</option>
                                            @foreach ($cat_plato as $cp)
                                                <option value="{{ $cp->IdCategoriaPlatos }}">{{ $cp->NombreCategoriaPlato }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="invalid-feedback">Seleccione una categoría para el plato.</div>
                                </div>

                                @include('platos.partials.campos-extra', ['plato' => null])
                            </div>

                        </div>
                    </div>

                    <!-- Footer del modal con botones funcionales -->
                    <div class="modal-footer bg-white px-4 py-3 border-top border-secondary border-opacity-10 d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light px-4 py-2 rounded-3 text-secondary fw-semibold border" data-dismiss="modal">
                            Cancelar
                        </button>
                        <button type="submit" class="btn text-white px-4 py-2 rounded-3 fw-semibold shadow-sm transition-all" id="btnGuardar" style="background-color: #EA580C; border-color: #EA580C;">
                            <i class="fa fa-save me-1"></i> Guardar Plato
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Efecto hover suave para el botón principal corporativo */
    #CrearPlato #btnGuardar:hover {
        background-color: #C2410C !important;
        border-color: #C2410C !important;
    }
</style>
