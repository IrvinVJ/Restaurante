<!-- Creando el modal CrearProducto -->
<div class="modal fade" id="CrearProducto" tabindex="-1" aria-labelledby="CrearProductoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <!-- Header moderno con gradiente anaranjado y botones funcionales (Minimizar y Cerrar) -->
            <div class="modal-header px-4 py-3 border-bottom-0 text-white" style="background: linear-gradient(135deg, #EA580C 0%, #C2410C 100%);">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle p-2 bg-white bg-opacity-10 text-white d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                        <i class="fa fa-box-open fs-5"></i>
                    </div>
                    <div>
                        <h5 class="modal-title text-white fw-bold m-0" id="CrearProductoLabel">Nuevo Producto</h5>
                        <p class="text-white text-opacity-75 small m-0">Registra un nuevo ítem en el inventario del sistema</p>
                    </div>
                </div>
                <!-- Controles del Header: Minimizar y Cerrar -->
                <div class="d-flex align-items-center gap-2">

                    <button type="button" class="btn-close btn-close-white shadow-none m-0" data-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <form action="{{ route('productos.store') }}" method="POST" class="needs-validation" novalidate>
                @csrf
                <!-- Contenedor colapsable para el funcionamiento del botón minimizar -->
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
                                <!-- Nombre del Producto -->
                                <div class="col-12">
                                    <label for="NombreProducto" class="form-label fw-semibold text-dark small mb-1">Nombre del Producto <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-muted px-3"><i class="fa fa-tag"></i></span>
                                        <input type="text" class="form-control border-start-0 ps-0 shadow-none bg-light" name="NombreProducto" id="NombreProducto" placeholder="Ej. Arroz" required autocomplete="off">
                                    </div>
                                    <div class="invalid-feedback">Por favor ingrese el nombre del producto.</div>
                                </div>

                                <!-- Stock / Cantidad -->
                                <div class="col-md-6">
                                    <label for="Stock" class="form-label fw-semibold text-dark small mb-1">Cantidad Inicial / Stock <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-muted px-3"><i class="fa fa-cubes"></i></span>
                                        <input type="number" min="0" step="1" class="form-control border-start-0 ps-0 shadow-none bg-light" name="Stock" id="Stock" placeholder="Ej. 50" required>
                                    </div>
                                    <div class="invalid-feedback">Ingrese una cantidad válida.</div>
                                </div>

                                <!-- Unidad de Medida -->
                                <div class="col-md-6">
                                    <label for="IdUnidadMedida" class="form-label fw-semibold text-dark small mb-1">Unidad de Medida <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-muted px-3"><i class="fa fa-balance-scale"></i></span>
                                        <select class="form-select border-start-0 ps-0 shadow-none bg-light" name="IdUnidadMedida" id="IdUnidadMedida" required>
                                            <option value="" selected disabled>Seleccionar unidad...</option>
                                            @foreach ($um as $u)
                                                <option value="{{ $u->IdUnidadMedida }}">{{ $u->DescripcionUM }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="invalid-feedback">Seleccione una unidad de medida.</div>
                                </div>

                                <!-- Precio del Producto -->
                                <div class="col-12">
                                    <label for="PrecioProducto" class="form-label fw-semibold text-dark small mb-1">Precio Unitario (S/.) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-muted px-3"><i class="fa fa-dollar-sign"></i></span>
                                        <input type="number" min="0.01" step="0.01" class="form-control border-start-0 ps-0 shadow-none bg-light" name="PrecioProducto" id="PrecioProducto" placeholder="0.00" required>
                                    </div>
                                    <div class="invalid-feedback">Ingrese un precio válido.</div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Footer del modal con botón de cancelar funcional (data-bs-dismiss) y botón principal anaranjado -->
                    <div class="modal-footer bg-white px-4 py-3 border-top border-secondary border-opacity-10 d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-light px-4 py-2 rounded-3 text-secondary fw-semibold border" data-dismiss="modal">
                            Cancelar
                        </button>
                        <button type="submit" class="btn text-white px-4 py-2 rounded-3 fw-semibold shadow-sm transition-all" id="btnGuardar" style="background-color: #EA580C; border-color: #EA580C;">
                            <i class="fa fa-save me-1"></i> Guardar Producto
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
