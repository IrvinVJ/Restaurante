<?php

/*
|--------------------------------------------------------------------------
| Planes de suscripción
|--------------------------------------------------------------------------
|
| Cada restaurante tiene su propia instalación y su propio .env.
| El plan y la fecha de vencimiento se definen ahí (el cliente no tiene
| acceso al .env, solo tú como proveedor):
|
|   APP_PLAN=basico|pro|premium
|   APP_PLAN_VENCE=2027-01-31      (vacío = sin vencimiento)
|   APP_PLAN_DIAS_GRACIA=5
|
| Después de cambiarlo en producción ejecuta: php artisan config:cache
|
*/

return [

    'actual' => env('APP_PLAN', 'premium'),

    'vence' => env('APP_PLAN_VENCE'),

    'dias_gracia' => (int) env('APP_PLAN_DIAS_GRACIA', 5),

    // Datos de contacto que verá el restaurante cuando su plan no incluya
    // un módulo o cuando la suscripción esté vencida.
    'contacto' => [
        'whatsapp' => env('SOPORTE_WHATSAPP', ''),
        'email' => env('SOPORTE_EMAIL', ''),
    ],

    /*
    | Módulos disponibles:
    |  mesas, pedidos, ventas, carta, clientes, reservaciones, configuracion,
    |  compras (productos e ingresos), presupuesto (recetas), reportes (gráficos),
    |  api, pedidos_qr, sucursales, marca_propia, fotos_carta (fotos de platos)
    |  (marcar platos como "agotado" está incluido en todos los planes)
    */
    'planes' => [

        'basico' => [
            'nombre' => 'Básico',
            'max_usuarios' => 3,
            'modulos' => [
                'mesas', 'pedidos', 'ventas', 'carta', 'clientes',
                'reservaciones', 'configuracion',
            ],
        ],

        'pro' => [
            'nombre' => 'Pro',
            'max_usuarios' => 8,
            'modulos' => [
                'mesas', 'pedidos', 'ventas', 'carta', 'clientes',
                'reservaciones', 'configuracion',
                'compras', 'presupuesto', 'reportes', 'api', 'pedidos_qr',
            ],
        ],

        'premium' => [
            'nombre' => 'Premium',
            'max_usuarios' => null, // ilimitado
            'modulos' => [
                'mesas', 'pedidos', 'ventas', 'carta', 'clientes',
                'reservaciones', 'configuracion',
                'compras', 'presupuesto', 'reportes', 'api', 'pedidos_qr',
                'sucursales', 'marca_propia', 'fotos_carta',
            ],
        ],
    ],
];
