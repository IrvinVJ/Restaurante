@extends('adminlte::page')

@section('title', 'Editar Empresa')

@section('content_header')
@stop

@section('content')
    <section class="py-4">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
            <div>
                <h3 class="font-weight-bold text-dark mb-1">Editar Empresa</h3>
                <p class="text-muted mb-0">Actualiza los datos y el logotipo de {{ $empresa->NombreEmpresa }}.</p>
            </div>

            <a href="{{ route('empresas.index') }}" class="btn btn-outline-secondary mt-3 mt-md-0">
                <i class="fa fa-arrow-left mr-1"></i> Volver
            </a>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9">

                <form action="{{ route('empresas.update', $empresa->IdEmpresa) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="card border-0 shadow-sm rounded-lg">

                        <div class="card-header text-white py-3"
                            style="background:linear-gradient(135deg,#EA580C,#C2410C);">
                            <h5 class="font-weight-bold mb-0">
                                <i class="fa fa-building mr-2"></i>
                                Información de la Empresa
                            </h5>
                        </div>

                        <div class="card-body p-4">

                            <div class="text-center mb-4">
                                @if (!empty($empresa->LogoEmpresa))
                                    <img src="{{ asset('storage/' . $empresa->LogoEmpresa) }}"
                                        alt="Logo de {{ $empresa->NombreEmpresa }}"
                                        class="img-thumbnail shadow-sm"
                                        style="max-height: 95px; object-fit: contain; background: #FFF7ED; padding: 6px;">
                                @else
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle"
                                        style="width:75px;height:75px;background:#FFF7ED;">
                                        <i class="fa fa-building fa-2x" style="color:#EA580C;"></i>
                                    </div>
                                @endif
                            </div>

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <strong>Verifica los siguientes datos:</strong>
                                    <ul class="mb-0 mt-2">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="form-group">
                                <label for="NombreEmpresa" class="font-weight-bold">
                                    Nombre de la Empresa <span class="text-danger">*</span>
                                </label>

                                <input type="text" name="NombreEmpresa" id="NombreEmpresa"
                                    class="form-control @error('NombreEmpresa') is-invalid @enderror"
                                    value="{{ old('NombreEmpresa', $empresa->NombreEmpresa) }}"
                                    placeholder="Ingrese el nombre de la empresa"
                                    maxlength="255" required>

                                @error('NombreEmpresa')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="RucEmpresa" class="font-weight-bold">
                                    RUC <small class="text-muted">(Opcional)</small>
                                </label>

                                <input type="text" name="RucEmpresa" id="RucEmpresa"
                                    class="form-control @error('RucEmpresa') is-invalid @enderror"
                                    value="{{ old('RucEmpresa', $empresa->RucEmpresa) }}"
                                    placeholder="Ingrese los 11 dígitos del RUC"
                                    maxlength="11" minlength="11" pattern="[0-9]{11}" inputmode="numeric">

                                <small class="form-text text-muted">
                                    Puedes dejar este campo vacío. Si lo ingresas, debe contener 11 dígitos.
                                </small>

                                @error('RucEmpresa')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="DireccionEmpresa" class="font-weight-bold">
                                    Dirección
                                </label>

                                <input type="text" name="DireccionEmpresa" id="DireccionEmpresa"
                                    class="form-control @error('DireccionEmpresa') is-invalid @enderror"
                                    value="{{ old('DireccionEmpresa', $empresa->DireccionEmpresa) }}"
                                    placeholder="Ingrese la dirección"
                                    maxlength="255">

                                @error('DireccionEmpresa')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <hr>

                            <h6 class="font-weight-bold text-dark mb-3">
                                <i class="fa fa-map-marker-alt mr-2" style="color:#EA580C;"></i>
                                Ubicación Geográfica
                            </h6>

                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="DistritoEmpresa" class="font-weight-bold">
                                            Distrito
                                        </label>

                                        <input type="text" name="DistritoEmpresa" id="DistritoEmpresa"
                                            class="form-control @error('DistritoEmpresa') is-invalid @enderror"
                                            value="{{ old('DistritoEmpresa', $empresa->DistritoEmpresa) }}"
                                            placeholder="Distrito" maxlength="100">

                                        @error('DistritoEmpresa')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="ProvinciaEmpresa" class="font-weight-bold">
                                            Provincia
                                        </label>

                                        <input type="text" name="ProvinciaEmpresa" id="ProvinciaEmpresa"
                                            class="form-control @error('ProvinciaEmpresa') is-invalid @enderror"
                                            value="{{ old('ProvinciaEmpresa', $empresa->ProvinciaEmpresa) }}"
                                            placeholder="Provincia" maxlength="100">

                                        @error('ProvinciaEmpresa')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="DepartamentoEmpresa" class="font-weight-bold">
                                            Departamento
                                        </label>

                                        <input type="text" name="DepartamentoEmpresa" id="DepartamentoEmpresa"
                                            class="form-control @error('DepartamentoEmpresa') is-invalid @enderror"
                                            value="{{ old('DepartamentoEmpresa', $empresa->DepartamentoEmpresa) }}"
                                            placeholder="Departamento" maxlength="100">

                                        @error('DepartamentoEmpresa')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <h6 class="font-weight-bold text-dark mb-3">
                                <i class="fa fa-image mr-2" style="color:#EA580C;"></i>
                                Logotipo de la Empresa
                            </h6>

                            <div class="form-group mb-0">
                                <label for="LogoEmpresa" class="font-weight-bold">
                                    Cambiar Logo <small class="text-muted">(Opcional)</small>
                                </label>

                                <input type="file" name="LogoEmpresa" id="LogoEmpresa"
                                    class="form-control-file @error('LogoEmpresa') is-invalid @enderror"
                                    accept="image/jpeg,image/png,image/jpg,image/webp">

                                <small class="form-text text-muted">
                                    Formatos permitidos: JPEG, PNG, JPG o WEBP. Tamaño máximo: 2 MB. Si no eliges uno nuevo, se conservará el actual.
                                </small>

                                @error('LogoEmpresa')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror

                                <div id="previewLogoContainer" class="mt-3 d-none">
                                    <span class="d-block small text-muted mb-1">Vista previa del nuevo logo:</span>
                                    <img id="previewLogoImg" src="#" alt="Vista previa del nuevo logo"
                                        class="img-thumbnail" style="max-height: 140px; object-fit: contain;">
                                </div>
                            </div>

                        </div>

                        <div class="card-footer bg-white d-flex justify-content-end">
                            <a href="{{ route('empresas.index') }}" class="btn btn-secondary mr-2">
                                <i class="fa fa-times mr-1"></i> Cancelar
                            </a>

                            <button type="submit" class="btn text-white" style="background-color:#EA580C;">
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
        .rounded-lg {
            border-radius: 12px !important;
        }

        .form-control {
            border-radius: 6px;
        }

        .form-control:focus {
            border-color: #EA580C;
            box-shadow: 0 0 0 0.15rem rgba(234, 88, 12, .15);
        }
    </style>
@stop

@section('js')
    <script>
        $(document).ready(function() {
            $('#RucEmpresa').on('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '').slice(0, 11);
            });

            $('#LogoEmpresa').on('change', function() {
                const archivo = this.files && this.files[0];
                const contenedor = $('#previewLogoContainer');
                const imagen = $('#previewLogoImg');

                if (!archivo) {
                    imagen.attr('src', '#');
                    contenedor.addClass('d-none');
                    return;
                }

                const lector = new FileReader();
                lector.onload = function(e) {
                    imagen.attr('src', e.target.result);
                    contenedor.removeClass('d-none');
                };
                lector.readAsDataURL(archivo);
            });
        });
    </script>
@stop
