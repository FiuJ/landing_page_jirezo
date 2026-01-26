<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
class Portfolio extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'image',
        'client_name',
        'project_date',
        'description',
        'is_active',
        'sort_order',
        'web_category_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'project_date' => 'date', // Agar bisa diformat tanggalnya dengan mudah
    ];
 public function webCategory()
    {
        return $this->belongsTo(WebCategory::class, 'web_category_id');
    }
    protected static function booted(): void
    {
        // UBAH: Tipe data harus 'Portfolio' (atau 'self'), bukan 'SiteSetting'
        // UBAH: Variable ganti jadi $portfolio biar tidak bingung
        static::saving(function (Portfolio $portfolio) {
            
            // UBAH: Cek kolom 'image' milik Portfolio, bukan 'site_logo'
            if ($portfolio->isDirty('image') && $portfolio->image != null) {
                $portfolio->image = self::convertToWebp($portfolio->image);
            }

            // Hapus pengecekan site_favicon, hero_image, dll karena tidak ada di tabel portfolios
        });

        // 2. EVENT SAAT UPDATE (GANTI GAMBAR)
        // Fungsinya: Hapus gambar lama jika user mengupload gambar baru
        static::updating(function (Portfolio $portfolio) {
            // Cek jika kolom 'image' berubah (ada upload baru)
            if ($portfolio->isDirty('image')) {
                // Ambil nama file lama dari database sebelum di-update
                $oldImage = $portfolio->getOriginal('image');

                // Jika ada file lama, hapus dari storage
                if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                    Storage::disk('public')->delete($oldImage);
                }
            }
        });

        // 3. EVENT SAAT DELETE (HAPUS DATA)
        // Fungsinya: Hapus gambar saat data portfolio dihapus
        static::deleted(function (Portfolio $portfolio) {
            if ($portfolio->image && Storage::disk('public')->exists($portfolio->image)) {
                Storage::disk('public')->delete($portfolio->image);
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
}