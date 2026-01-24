<?php

namespace App\Filament\Widgets;

use App\Models\Inquiry;
use App\Models\Service;
use App\Models\Portfolio;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends BaseWidget
{
    // Update otomatis setiap 15 detik
    protected static ?string $pollingInterval = '15s';

    protected function getStats(): array
    {
        // Hitung Pesan Belum Dibaca
        $unreadInbox = Inquiry::where('status', 'unread')->count();

        return [
            // KARTU 1: KOTAK MASUK (Bisa diklik)
            Stat::make('Pesan Belum Dibaca', $unreadInbox)
                ->description($unreadInbox > 0 ? 'Segera balas pesan klien!' : 'Tidak ada pesan baru')
                ->descriptionIcon('heroicon-m-envelope')
                ->color($unreadInbox > 0 ? 'danger' : 'success')
                ->chart($unreadInbox > 0 ? [0, 5, 10, 5, 2] : null)
                // Link menuju halaman Inbox
                ->url(route('filament.admin.resources.inquiries.index')),

            // KARTU 2: LAYANAN AKTIF
            Stat::make('Total Layanan', Service::where('is_active', true)->count())
                ->description('Layanan yang tampil di website')
                ->descriptionIcon('heroicon-m-sparkles')
                ->color('primary'),

            // KARTU 3: PORTFOLIO (Bisa diklik)
            Stat::make('Galeri Proyek', Portfolio::count())
                ->description('Total proyek tersimpan')
                ->descriptionIcon('heroicon-m-camera')
                ->color('info')
                // Link menuju halaman Portfolio
                ->url(route('filament.admin.resources.portfolios.index')),
        ];
    }
}