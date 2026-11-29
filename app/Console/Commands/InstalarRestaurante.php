<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Support\Plan;
use Database\Seeders\SeederTablaPermisos;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Prepara una instalación nueva para un restaurante:
 *  - crea/actualiza los permisos
 *  - crea los roles por defecto (sin pisar roles ya personalizados)
 *  - crea o actualiza el usuario administrador (Gerente General)
 *
 * Se puede ejecutar varias veces sin duplicar nada.
 *
 *   php artisan restaurante:instalar
 *   php artisan restaurante:instalar --email=admin@mirestaurante.com --nombre="Juan Pérez"
 */
class InstalarRestaurante extends Command
{
    protected $signature = 'restaurante:instalar
                            {--email= : Correo del administrador}
                            {--nombre=Administrador : Nombre del administrador}
                            {--password= : Contraseña (si se omite, se pide o se genera una segura)}';

    protected $description = 'Crea permisos, roles por defecto y el usuario administrador del restaurante';

    /** Rol administrador: siempre recibe TODOS los permisos. */
    public const ROL_ADMIN = 'Gerente General';

    /** Roles por defecto (solo se crean si no existen). */
    private const ROLES = [
        'Gerente de Ventas' => [
            'ver-producto', 'crear-producto', 'editar-producto', 'borrar-producto',
            'ver-presupuesto', 'crear-presupuesto', 'editar-presupuesto', 'borrar-presupuesto',
            'ver-ingreso', 'crear-ingreso', 'editar-ingreso', 'borrar-ingreso',
            'ver-plato', 'ver-mesa',
            'ver-pedido', 'crear-pedido', 'editar-pedido', 'borrar-pedido',
            'ver-cliente', 'crear-cliente', 'editar-cliente', 'borrar-cliente',
            'ver-reservacion', 'crear-reservacion', 'editar-reservacion', 'borrar-reservacion',
            'ver-venta', 'crear-venta', 'editar-venta', 'borrar-venta',
            'ver-reporte',
        ],
        'Chef' => [
            'ver-presupuesto', 'crear-presupuesto', 'editar-presupuesto', 'borrar-presupuesto',
            'ver-plato', 'crear-plato', 'editar-plato', 'borrar-plato',
            'ver-pedido', 'editar-pedido', 'ver-cocina',
        ],
        'Asistente de Cocina' => [
            'ver-plato', 'ver-pedido', 'editar-pedido', 'ver-cocina',
        ],
        'Mesero' => [
            'ver-plato',
            'ver-mesa', 'crear-mesa', 'editar-mesa', 'borrar-mesa',
            'ver-pedido', 'crear-pedido', 'editar-pedido', 'borrar-pedido', 'editar-detalle-pedido',
            'ver-cliente', 'crear-cliente', 'editar-cliente', 'borrar-cliente',
            'ver-reservacion',
        ],
    ];

    public function handle(): int
    {
        $this->info('Instalando restaurante (plan: ' . Plan::nombre() . ')');

        // 1. Permisos
        (new SeederTablaPermisos())->run();
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $this->line('  ✔ Permisos: ' . Permission::count());

        // 2. Roles
        $admin = Role::firstOrCreate(['name' => self::ROL_ADMIN, 'guard_name' => 'web']);
        $admin->syncPermissions(Permission::all());
        $this->line('  ✔ Rol "' . self::ROL_ADMIN . '" con todos los permisos');

        foreach (self::ROLES as $nombre => $permisos) {
            $rol = Role::firstOrCreate(['name' => $nombre, 'guard_name' => 'web']);
            if ($rol->wasRecentlyCreated) {
                $rol->syncPermissions($permisos);
                $this->line('  ✔ Rol "' . $nombre . '" creado');
            } else {
                $this->line('  • Rol "' . $nombre . '" ya existía (no se modificó)');
            }
        }
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // 3. Usuario administrador
        $email = $this->option('email') ?: $this->ask('Correo del administrador');
        $nombre = $this->option('nombre') ?: 'Administrador';

        if (Validator::make(['email' => $email], ['email' => 'required|email|max:255'])->fails()) {
            $this->error('Correo inválido.');
            return self::FAILURE;
        }

        $existente = User::where('email', $email)->first();
        if ($existente && !$this->option('password')
            && !$this->confirm('El usuario ' . $email . ' ya existe. ¿Cambiar su contraseña?', false)) {
            $existente->assignRole(self::ROL_ADMIN);
            $this->info('Listo. Se mantuvo la contraseña de ' . $email . '.');
            return self::SUCCESS;
        }

        [$password, $generada] = $this->obtenerPassword();
        if ($password === null) {
            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            ['name' => $existente->name ?? $nombre, 'password' => Hash::make($password)]
        );
        $user->assignRole(self::ROL_ADMIN);

        $this->newLine();
        $this->info('Administrador listo: ' . $email);
        if ($generada) {
            $this->warn('Contraseña generada (guárdala, no se volverá a mostrar): ' . $password);
        }

        return self::SUCCESS;
    }

    /** @return array{0: ?string, 1: bool} [contraseña, fue generada] */
    private function obtenerPassword(): array
    {
        $password = $this->option('password');

        if (!$password && $this->input->isInteractive()) {
            $password = $this->secret('Contraseña (mín. 8 caracteres, Enter para generar una)');
            if ($password && $password !== $this->secret('Repite la contraseña')) {
                $this->error('Las contraseñas no coinciden.');
                return [null, false];
            }
        }

        if (!$password) {
            return [Str::password(14, true, true, false), true];
        }

        if (strlen($password) < 8) {
            $this->error('La contraseña debe tener al menos 8 caracteres.');
            return [null, false];
        }

        return [$password, false];
    }
}
