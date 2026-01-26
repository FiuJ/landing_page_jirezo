<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
class SiteSetting extends Model
{
    use HasFactory;

    /**
     * Daftar kolom yang boleh diisi (Mass Assignable)
     */
    protected $fillable = [
        // 1. Identitas & Kontak
        'site_name',
        'site_tagline',
        'site_logo',
        'site_favicon',
        'whatsapp_number',
        'email_address',
        'address',
        'google_maps_embed',

       'theme_colors',
        // 3. Hero Section
        'hero_title',
        'hero_description',
        'hero_image',
        'hero_cta_text',
        'hero_cta_link',
        'hero_bg_color',
        'hero_bg_gradient_end',


        // 4. About Section (Dengan Toggle)
        'show_about',
        'about_title',
        'about_description',
        'about_image',

        // 5. Toggle Modul Lain (Sakelar)
        'show_services',
        'show_portfolios',
        'show_testimonials',
        'show_teams',
        'show_faqs',
        'show_contact',

        // 6. SEO
        'meta_description',
        'meta_keywords',
        'web_category_id',
    ];

    /**
     * Konversi tipe data otomatis
     * Agar '1' dibaca True, dan '0' dibaca False oleh Laravel
     */
    protected $casts = [
        'show_about' => 'boolean',
        'show_services' => 'boolean',
        'show_portfolios' => 'boolean',
        'show_testimonials' => 'boolean',
        'show_teams' => 'boolean',
        'show_faqs' => 'boolean',
        'show_contact' => 'boolean',
        'theme_colors' => 'array'
    ];

    protected static function booted(): void
    {
        static::saving(function (SiteSetting $setting) {
            // Cek apakah ada upload LOGO baru?
            if ($setting->isDirty('site_logo') && $setting->site_logo != null) {
                $setting->site_logo = self::convertToWebp($setting->site_logo);
            }

            // Cek apakah ada upload FAVICON baru?
            if ($setting->isDirty('site_favicon') && $setting->site_favicon != null) {
                $setting->site_favicon = self::convertToWebp($setting->site_favicon);
            }

            // Lakukan hal sama untuk HERO IMAGE, ABOUT IMAGE, dll jika mau
            if ($setting->isDirty('hero_image') && $setting->hero_image != null) {
                $setting->hero_image = self::convertToWebp($setting->hero_image);
            }
        });
    }

    /**
     * Fungsi Helper untuk Konversi Gambar ke WebP
     */
    private static function convertToWebp($path)
    {
        // 1. Ambil path fisik file di storage
        $disk = Storage::disk('public');
        $fullPath = $disk->path($path);

        // Jika file tidak ada (misal error upload), kembalikan path asli
        if (!file_exists($fullPath))
            return $path;

        // 2. Cek apakah sudah webp? Kalau sudah, biarkan.
        if (str_ends_with(strtolower($fullPath), '.webp'))
            return $path;

        // 3. Buat nama file baru dengan akhiran .webp
        $newPath = preg_replace('/\.[^.]+$/', '.webp', $path);
        $newFullPath = preg_replace('/\.[^.]+$/', '.webp', $fullPath);

        try {
            // 4. Proses Konversi (Quality 80% sudah sangat bagus)
            Image::make($fullPath)->encode('webp', 80)->save($newFullPath);

            // 5. Hapus file lama (JPG/PNG) agar hemat storage
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }

            return $newPath; // Kembalikan path baru ke database
        } catch (\Exception $e) {
            // Jika gagal konversi, pakai file asli saja
            return $path;
        }
    }

    public function webCategory()
    {
        return $this->belongsTo(WebCategory::class, 'web_category_id');
    }
}