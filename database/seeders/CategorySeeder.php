<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\User;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Buscamos el primer usuario (ID 1)
        // OJO: Asegúrate de registrarte en la web antes de ejecutar esto
        $user = User::first();

        if (!$user) {
            $this->command->info('⚠️  Primero regístrate en la app para crear un usuario.');
            return;
        }

        $categories = [
            // GASTOS (Expenses)
            ['name' => 'Vivienda',      'type' => 'expense', 'color' => '#ef4444'], // Rojo
            ['name' => 'Comida',        'type' => 'expense', 'color' => '#f97316'], // Naranja
            ['name' => 'Transporte',    'type' => 'expense', 'color' => '#eab308'], // Amarillo
            ['name' => 'Ocio',          'type' => 'expense', 'color' => '#8b5cf6'], // Violeta
            ['name' => 'Salud',         'type' => 'expense', 'color' => '#06b6d4'], // Cyan
            ['name' => 'Suscripciones', 'type' => 'expense', 'color' => '#ec4899'], // Rosa
            ['name' => 'Otros',         'type' => 'expense', 'color' => '#6b7280'], // Gris

            // INGRESOS (Incomes)
            ['name' => 'Nómina',        'type' => 'income',  'color' => '#22c55e'], // Verde
            ['name' => 'Inversiones',   'type' => 'income',  'color' => '#10b981'], // Esmeralda
            ['name' => 'Regalos',       'type' => 'income',  'color' => '#3b82f6'], // Azul
        ];

        foreach ($categories as $category) {
            Category::create([
                'user_id' => $user->id,
                'name'    => $category['name'],
                'type'    => $category['type'],
                'color'   => $category['color'],
            ]);
        }
    }
}