<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ServiceFactory extends Factory
{
    public function definition(): array
    {
        // Daftar nama menu yang realistis untuk Coffee Shop
        $menuNames = [
            'Kopi Susu Gula Aren',
            'Caramel Macchiato',
            'Hazelnut Latte',
            'Americano Hot',
            'V60 Manual Brew',
            'Japanese Cold Drip',
            'Butter Croissant',
            'Pain Au Chocolat',
            'Spicy Tuna Toast',
            'Dimsum Mentai',
            'Matcha Latte',
            'Red Velvet Ice',
            'Lemon Tea Fresh',
            'Lychee Yakult'
        ];

        $selectedName = $this->faker->unique()->randomElement($menuNames);

        return [
            // Ambil ID Kategori secara acak dari database
            'category_id' => Category::inRandomOrder()->first()?->id ?? 1,
            
            'title' => $selectedName,
            'slug' => Str::slug($selectedName),
            'icon' => null, // Biarkan kosong atau isi 'default.jpg' jika ada
            
            // Harga kelipatan ribuan (Contoh: 25000, 32000)
            'price' => $this->faker->numberBetween(18, 55) * 1000, 
            
            'short_description' => $this->faker->sentence(10),
            
            // Generate HTML paragraf untuk deskripsi lengkap
            'full_description' => '<p>' . implode('</p><p>', $this->faker->paragraphs(3)) . '</p>',
            
            'is_active' => true,
            'sort_order' => $this->faker->numberBetween(0, 100),
        ];
    }
}