<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class InquiryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->email(),
            'phone' => $this->faker->phoneNumber(),
            'subject' => $this->faker->sentence(4),
            'message' => $this->faker->paragraph(2),
            'status' => $this->faker->randomElement(['unread', 'read', 'contacted']),
        ];
    }
}