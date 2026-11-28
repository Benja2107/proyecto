<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

// crea o actualiza una cuenta, la contraseña se pide por consola
// ej: php artisan usuarios:crear "Juan Pérez" juan.perez@ucsc.cl --rut=12.345.678-9 --rol=docente
class CrearUsuario extends Command
{
    protected $signature = 'usuarios:crear
        {nombre : Nombre completo}
        {correo : Correo institucional}
        {--rut= : RUT (opcional, permite ingresar con él)}
        {--rol=docente : docente o encargado}';

    protected $description = 'Crea o actualiza una cuenta de docente o encargado del pañol';

    public function handle(): int
    {
        $datos = [
            'name' => trim($this->argument('nombre')),
            'email' => Str::lower(trim($this->argument('correo'))),
            'rut' => $this->option('rut') ? User::normalizarRut($this->option('rut')) : null,
            'rol' => Str::lower($this->option('rol')),
        ];

        $existente = User::where('email', $datos['email'])->first();

        $validador = Validator::make($datos, [
            'name' => ['required', 'max:255'],
            'email' => ['required', 'email'],
            'rut' => ['nullable', 'regex:/^\d{7,8}-[\dK]$/', "unique:users,rut,{$existente?->id}"],
            'rol' => ['in:' . User::DOCENTE . ',' . User::ENCARGADO],
        ], [
            'email.email' => 'El correo no es válido.',
            'rut.regex' => 'El RUT no tiene un formato válido (ej. 12.345.678-9).',
            'rut.unique' => 'Ese RUT ya pertenece a otra cuenta.',
            'rol.in' => 'El rol debe ser "docente" o "encargado".',
        ]);

        if ($validador->fails()) {
            foreach ($validador->errors()->all() as $error) {
                $this->error($error);
            }
            return self::FAILURE;
        }

        $password = $this->secret('Contraseña (mínimo 8 caracteres)');
        if (strlen((string) $password) < 8) {
            $this->error('La contraseña debe tener al menos 8 caracteres.');
            return self::FAILURE;
        }
        if ($password !== $this->secret('Repite la contraseña')) {
            $this->error('Las contraseñas no coinciden.');
            return self::FAILURE;
        }

        User::updateOrCreate(['email' => $datos['email']], $datos + ['password' => $password]);

        $this->info(($existente ? 'Cuenta actualizada: ' : 'Cuenta creada: ') . "{$datos['name']} ({$datos['rol']})");
        return self::SUCCESS;
    }
}
