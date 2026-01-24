<?php

namespace App\Filament\Widgets;

use App\Models\Inquiry;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestInquiriesWidget extends BaseWidget
{
    protected static ?int $sort = 2; // Urutan tampilan (di bawah kotak statistik)
    protected int | string | array $columnSpan = 'full'; // Agar lebar penuh
    protected static ?string $heading = 'Pesan Masuk Terbaru';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                // Ambil 5 pesan terbaru saja
                Inquiry::query()->latest()->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Waktu')
                    ->since() // Tampil: "2 minutes ago"
                    ->color('gray'),
                
                Tables\Columns\TextColumn::make('name')
                    ->label('Pengirim')
                    ->weight('bold'),
                
                Tables\Columns\TextColumn::make('subject')
                    ->label('Subjek')
                    ->limit(30),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'unread' => 'danger',
                        'read' => 'gray',
                        'contacted' => 'success',
                    }),
            ])
            ->actions([
                // Tombol aksi cepat
                Tables\Actions\Action::make('open')
                    ->label('Buka')
                    ->url(fn (Inquiry $record): string => route('filament.admin.resources.inquiries.edit', $record)),
            ]);
    }
}