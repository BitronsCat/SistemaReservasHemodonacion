<?php

namespace Database\Seeders;

use App\Models\Reserva;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(10)->create();

        /*
        User::factory()->create([
            'name' => 'Juan García',
            'email' => 'juan@gmail.com',
            'blood_type' => 'O+',
        ]);
        */

        User::all()->each(function ($user) {
            // El faker utilizará el ID de un usuario ya creado
            Reserva::factory(
                fake()->numberBetween(1, 5)
            )->create([
                'user_id' => $user->id,
            ]);
        });
    }
}
