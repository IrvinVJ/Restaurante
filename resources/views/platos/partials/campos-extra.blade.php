{{-- Campos compartidos por "crear" y "editar" plato: disponibilidad y foto --}}
@php($sufijo = $plato ? 'Edit' : 'Crear')

<div class="col-12">
    <input type="hidden" name="Disponible" value="0">
    <div class="custom-control custom-switch mt-1">
        <input type="checkbox" class="custom-control-input" id="Disponible{{ $sufijo }}" name="Disponible" value="1"
               {{ old('Disponible', $plato ? (int) $plato->Disponible : 1) ? 'checked' : '' }}>
        <label class="custom-control-label fw-semibold small" for="Disponible{{ $sufijo }}">
            Disponible <span class="text-muted font-weight-normal">(desmárcalo si el plato está agotado hoy)</span>
        </label>
    </div>
</div>

@if (\App\Support\Plan::tiene('fotos_carta'))
    <div class="col-12">
        <label class="form-label fw-semibold text-dark small mb-1" for="FotoPlato{{ $sufijo }}">
            Foto del plato <span class="text-muted font-weight-normal">(opcional · JPG, PNG o WEBP · máx. 5 MB)</span>
        </label>
        <div class="d-flex align-items-center" style="gap:12px">
            <img id="preview{{ $sufijo }}" alt=""
                 src="{{ $plato && $plato->FotoPlato ? $plato->urlFoto() : '' }}"
                 style="width:84px;height:84px;object-fit:cover;border-radius:12px;border:1px solid #e5e7eb;background:#f9fafb;{{ $plato && $plato->FotoPlato ? '' : 'display:none' }}">
            <div class="flex-grow-1">
                <input type="file" class="form-control-file" name="FotoPlato" id="FotoPlato{{ $sufijo }}" accept="image/jpeg,image/png,image/webp"
                       onchange="(function(i){var p=document.getElementById('preview{{ $sufijo }}');if(i.files&&i.files[0]){p.src=URL.createObjectURL(i.files[0]);p.style.display='';}})(this)">
                <small class="text-muted d-block">Se optimiza automáticamente para que la carta cargue rápido.</small>
                @if ($plato && $plato->FotoPlato)
                    <div class="custom-control custom-checkbox mt-1">
                        <input type="checkbox" class="custom-control-input" id="QuitarFoto" name="QuitarFoto" value="1">
                        <label class="custom-control-label small text-danger" for="QuitarFoto">Quitar la foto actual</label>
                    </div>
                @endif
            </div>
        </div>
        @error('FotoPlato')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
@endif
