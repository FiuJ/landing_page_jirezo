<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Faq;
use App\Models\Inquiry;
use App\Models\Service;
use App\Models\Team;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        // $categories = ['Makanan Berat', 'Minuman Coffee', 'Minuman Non-Coffee', 'Snack & Pastry'];
        
        // foreach ($categories as $cat) {
        //     Category::firstOrCreate(
        //         ['slug' => Str::slug($cat)], // Cek biar gak duplikat
        //         [
        //             'name' => $cat,
        //             'is_active' => true,
        //             'show_image' => true,
        //         ]
        //     );
        // }

        // // 3. Buat 10 Menu (Service) menggunakan Factory
        // // Ini akan otomatis mengambil category_id dari yang sudah kita buat di atas
        // Service::factory(10)->create();

        // 2. FAQ (Tanya Jawab) - Buat 5 data
        Faq::factory(5)->create();

        // 3. Teams (Anggota Tim) - Buat 4 orang
        Team::factory(4)->create();

        // 4. Testimonials (Ulasan Klien) - Buat 6 ulasan
        Testimonial::factory(6)->create();

        // 5. Inquiries (Pesan Masuk) - Buat 8 pesan dummy
        Inquiry::factory(8)->create();
    }
}
