<?php

namespace App\Filament\Pages;

use App\Models\WebCategory;
use Filament\Pages\Page;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Set;
use Illuminate\Support\Str;

class Dashboard extends Page
{
    // Konfigurasi Halaman
    protected static ?string $navigationLabel = 'Pilih Kategori';
    protected static ?string $title = 'Portal Kategori';
    protected static string $view = 'filament.pages.dashboard';

    // Memuat Data Kategori
    protected function getViewData(): array
    {
        return [
            'categories' => WebCategory::where('is_active', true)->get(),
        ];
    }

    // --- ACTION 1: BUAT KATEGORI BARU ---
    // Kita buat ini sebagai function publik agar bisa dipanggil di Blade
    public function createCategoryAction(): Action
    {
        return CreateAction::make('createCategory')
            ->label('Buat Kategori Baru')
            ->model(WebCategory::class)
            ->form([
                TextInput::make('name')
                    ->label('Nama Kategori')
                    ->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),
                
                TextInput::make('slug')
                    ->disabled() // Auto-generate, jadi disable saja biar aman
                    ->dehydrated()
                    ->required(),
                
                Textarea::make('description')
                    ->label('Deskripsi Singkat')
                    ->rows(3),
            ])
            ->color('primary')
            ->size('lg');
    }

    // --- ACTION 2: PILIH & MASUK KATEGORI ---
    public function selectCategoryAction(): Action
    {
        return Action::make('selectCategory')
            ->requiresConfirmation()
            ->modalHeading('Masuk ke Dashboard')
            ->modalDescription('Anda akan mengelola konten di dalam kategori ini.')
            ->modalSubmitActionLabel('Ya, Lanjutkan')
            ->action(function (array $arguments) {
                // 1. Simpan Pilihan ke Session
                session()->put('selected_web_category_id', $arguments['category_id']);
                
                // 2. Redirect ke Halaman Menu/Layanan
                // Pastikan route ini benar (cek dengan php artisan route:list)
                return redirect()->to('/admin/services'); 
            });
    }

    // --- ACTION 3: EDIT KATEGORI ---
    public function editCategoryAction(): Action
    {
        return Action::make('editCategory')
            ->icon('heroicon-m-pencil-square')
            ->iconButton()
            ->color('gray')
            ->tooltip('Edit Kategori')
            ->model(WebCategory::class)
            ->form([
                TextInput::make('name')->required(),
                TextInput::make('slug')->required(),
                Textarea::make('description')->rows(3),
            ])
            ->action(function (WebCategory $record, array $data) {
                $record->update($data);
                $this->redirect(static::getUrl());
            });
    }

    // --- ACTION 4: HAPUS KATEGORI ---
    public function deleteCategoryAction(): Action
    {
        return Action::make('deleteCategory')
            ->icon('heroicon-m-trash')
            ->iconButton()
            ->color('danger')
            ->tooltip('Hapus Kategori')
            ->requiresConfirmation()
            ->modalHeading('Hapus Kategori')
            ->modalDescription('PERINGATAN: Menghapus kategori ini mungkin akan menyembunyikan layanan yang ada di dalamnya.')
            ->modalSubmitActionLabel('Hapus Permanen')
            ->model(WebCategory::class)
            ->action(function (WebCategory $record) {
                $record->delete();
                $this->redirect(static::getUrl());
            });
    }
}