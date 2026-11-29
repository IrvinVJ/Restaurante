<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Suscripción vencida</title>
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}">
</head>
<body class="hold-transition" style="background:#f4f6f9">
    <div class="container">
        <div class="row justify-content-center" style="min-height:100vh;align-items:center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body text-center p-5">
                        <i class="fas fa-calendar-times fa-3x text-danger mb-3"></i>
                        <h3 class="font-weight-bold">Suscripción vencida</h3>
                        <p class="text-muted mb-4">
                            El servicio venció el
                            <strong>{{ optional(\App\Support\Plan::fechaVencimiento())->format('d/m/Y') }}</strong>.
                            Tus datos están guardados y seguros. Renueva tu plan para volver a usar el sistema.
                        </p>
                        @if (config('planes.contacto.whatsapp'))
                            <a href="https://wa.me/{{ preg_replace('/\D/', '', config('planes.contacto.whatsapp')) }}?text={{ urlencode('Hola, quiero renovar mi suscripción del sistema de restaurante.') }}"
                               target="_blank" rel="noopener" class="btn btn-success">
                                <i class="fab fa-whatsapp"></i> Renovar por WhatsApp
                            </a>
                        @endif
                        @if (config('planes.contacto.email'))
                            <p class="mt-3 mb-0 small text-muted">{{ config('planes.contacto.email') }}</p>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="mt-4">
                            @csrf
                            <button class="btn btn-link text-muted">Cerrar sesión</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
