<?php

namespace App\Filament\Widgets;

use App\Models\Inquiry;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class InquiryChartWidget extends ChartWidget
{
    protected static ?string $heading = 'Grafik Pesan Masuk (30 Hari Terakhir)';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        // Butuh install package: composer require flowframe/laravel-trend
        // Jika belum install, pakai data manual sederhana dulu:
        
        $data = Inquiry::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->pluck('count', 'date')
            ->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Pesan',
                    'data' => array_values($data), // Data Y
                    'backgroundColor' => '#3b82f6',
                    'borderColor' => '#3b82f6',
                ],
            ],
            'labels' => array_keys($data), // Data X (Tanggal)
        ];
    }

    protected function getType(): string
    {
        return 'line'; // Bisa 'bar', 'line', 'pie'
    }
}