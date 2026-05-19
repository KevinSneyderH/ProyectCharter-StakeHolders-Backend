<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Profesor demo ─────────────────────────────────────────────────────
        User::firstOrCreate(
            ['email' => 'profesor@universidad.edu'],
            [
                'name'     => 'Miguel Ángel Pérez',
                'password' => Hash::make('password'),
                'role'     => 'professor',
            ]
        );

        // ── Estudiantes demo ──────────────────────────────────────────────────
        $students = [
            ['name' => 'Wilson Castro',    'email' => 'wilson@estudiante.edu'],
            ['name' => 'Kevin Hernández',  'email' => 'kevin@estudiante.edu'],
            ['name' => 'Antuan Peñaranda', 'email' => 'antuan@estudiante.edu'],
        ];

        foreach ($students as $student) {
            User::firstOrCreate(
                ['email' => $student['email']],
                [
                    'name'     => $student['name'],
                    'password' => Hash::make('password'),
                    'role'     => 'student',
                ]
            );
        }

        $this->command->info('✅ Usuarios demo creados:');
        $this->command->table(
            ['Nombre', 'Email', 'Rol', 'Contraseña'],
            [
                ['Miguel Ángel Pérez', 'profesor@universidad.edu', 'professor', 'password'],
                ['Wilson Castro',      'wilson@estudiante.edu',    'student',   'password'],
                ['Kevin Hernández',    'kevin@estudiante.edu',     'student',   'password'],
                ['Antuan Peñaranda',   'antuan@estudiante.edu',    'student',   'password'],
            ]
        );
    }
}
