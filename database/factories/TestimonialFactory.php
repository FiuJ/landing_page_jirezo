<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TestimonialFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'role' => $this->faker->company(), // Jabatan atau Nama Perusahaan
            'avatar' => null,
            'content' => $this->faker->paragraph(), // Isi testimoni
            'rating' => $this->faker->numberBetween(4, 5), // Rating bagus (4 atau 5)
            'is_featured' => $this->faker->boolean(20), // 20% kemungkinan muncul di halaman depan
            'sort_order' => $this->faker->numberBetween(1, 10),
        ];
    }
}