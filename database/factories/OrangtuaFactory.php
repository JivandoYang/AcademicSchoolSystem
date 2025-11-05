<?php

namespace Database\Factories;

use App\Models\Orangtua;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Orangtua>
 */
class OrangtuaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Orangtua::class;

    public function definition(): array
    {
        return [
            'nama_ayah' => $this->faker->name('male'),
            'nama_ibu' => $this->faker->name('female'),
            'no_telp' => $this->faker->phoneNumber,
            'alamat' => $this->faker->address,
        ];
    }
}
