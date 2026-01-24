<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TeamFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'position' => $this->faker->jobTitle(),
            'photo' => null, // Biarkan kosong atau isi path dummy
            'bio' => $this->faker->sentence(10),
            
            // Simulasi data JSON untuk Repeater Social Media
            'social_links' => [
                [
                    'platform' => 'Instagram',
                    'url' => 'https://instagram.com/' . $this->faker->userName
                ],
                [
                    'platform' => 'LinkedIn',
                    'url' => 'https://linkedin.com/in/' . $this->faker->userName
                ]
            ],
            
            'is_active' => true,
            'sort_order' => $this->faker->numberBetween(1, 10),
        ];
    }
}