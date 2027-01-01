<?php

namespace Database\Factories;

use App\Models\Reserva;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reserva>
 */
class ReservaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Necesitamos el ID del Usuario, ya que están relacionados
            'user_id' => User::factory(),

            'fecha' => fake()->dateTimeBetween('now', '+2 months')->format('Y-m-d'),

            'hora' => fake()->randomElement([
                '09:00:00',
                '09:30:00',
                '10:00:00',
                '10:30:00',
                '11:00:00',
                '11:30:00',
                '12:00:00',
            ]),

            'type' => fake()->randomElement([
                'Sangre',
                'Plasma',
                'PruebasMedula',
            ]),

            'status' => fake()->randomElement([
                'Pendiente',
                'Confirmada',
                'Cancelada',
                'Completada',
            ]),
        ];
    }
}
