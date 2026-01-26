<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InquiryResource\Pages;
use App\Models\Inquiry;
use Filament\Forms;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Grid;
use Illuminate\Database\Eloquent\Builder; // WAJIB: Tambahan Import Builder

class InquiryResource extends Resource
{
    protected static ?string $model = Inquiry::class;

    // Icon amplop surat
    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    
    protected static ?string $navigationLabel = 'Kotak Masuk / Pesan';
    protected static ?int $navigationSort = 5; // Urutan paling bawah

    // --- FITUR NOTIFIKASI SIDEBAR ---
    // Menampilkan angka jumlah pesan yang belum dibaca
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'unread')->count() ?: null;
    }
    public static function getEloquentQuery(): Builder
    {
        // Ambil query default
        $query = parent::getEloquentQuery();

        // Cek apakah user sudah memilih kategori di dashboard
        if (session()->has('selected_web_category_id')) {
            $query->where('web_category_id', session()->get('selected_web_category_id'));
        }

        return $query;
    }
    // Warna badge notifikasi (Merah)
    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Hidden::make('web_category_id')
                    ->default(session()->get('selected_web_category_id'))
                    ->required(),
                Grid::make(3)->schema([
                    // --- KOLOM KIRI (Isi Pesan) ---
                    Forms\Components\Group::make()
                        ->schema([
                            Section::make('Isi Pesan Pelanggan')
                                ->schema([
                                    TextInput::make('subject')
                                        ->label('Subjek')
                                        ->extraInputAttributes(['readonly' => true]), // Tidak bisa diedit
                                    
                                    Textarea::make('message')
                                        ->label('Pesan')
                                        ->rows(10)
                                        ->extraInputAttributes(['readonly' => true]), // Tidak bisa diedit
                                ]),
                        ])->columnSpan(2),

                    // --- KOLOM KANAN (Info Pengirim & Status) ---
                    Forms\Components\Group::make()
                        ->schema([
                            Section::make('Status Penanganan')
                                ->schema([
                                    Select::make('status')
                                        ->label('Status Pesan')
                                        ->options([
                                            'unread' => 'Belum Dibaca',
                                            'read' => 'Sudah Dibaca',
                                            'contacted' => 'Sudah Dibalas / Dihubungi',
                                        ])
                                        ->default('unread')
                                        ->required()
                                        ->native(false),
                                ]),

                            Section::make('Info Pengirim')
                                ->schema([
                                    TextInput::make('name')
                                        ->label('Nama Pengirim')
                                        ->extraInputAttributes(['readonly' => true]),

                                    TextInput::make('email')
                                        ->label('Email')
                                        ->email()
                                        ->suffixIcon('heroicon-m-envelope')
                                        ->extraInputAttributes(['readonly' => true]),

                                    TextInput::make('phone')
                                        ->label('No. Telepon/WA')
                                        ->suffixIcon('heroicon-m-phone')
                                        ->extraInputAttributes(['readonly' => true]),

                                    TextInput::make('created_at')
                                        ->label('Diterima Tanggal')
                                        ->disabled(),
                                ]),
                        ])->columnSpan(1),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('subject')
                    ->label('Subjek')
                    ->searchable()
                    ->limit(30),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'unread' => 'danger',    // Merah
                        'read' => 'gray',        // Abu-abu
                        'contacted' => 'success',// Hijau
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'unread' => 'Belum Dibaca',
                        'read' => 'Sudah Dibaca',
                        'contacted' => 'Selesai',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc') // Pesan terbaru di atas
            ->filters([
                // Filter pesan yang belum dibaca
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'unread' => 'Belum Dibaca',
                        'read' => 'Sudah Dibaca',
                        'contacted' => 'Selesai',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(), // Tombol "Lihat" (Mata)
                Tables\Actions\EditAction::make()  // Tombol "Edit" (Pensil) untuk ubah status
                    ->label('Ubah Status'), 
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInquiries::route('/'),
            'create' => Pages\CreateInquiry::route('/create'),
            'edit' => Pages\EditInquiry::route('/{record}/edit'),
        ];
    }
    
    // Matikan tombol "New Inquiry" karena data datang dari Frontend, bukan Admin
    public static function canCreate(): bool
    {
        return false; 
    }
}