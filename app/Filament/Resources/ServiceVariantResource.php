<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceVariantResource\Pages;
use App\Models\ServiceVariant;
use Filament\Forms;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Illuminate\Database\Eloquent\Builder; // WAJIB: Tambahan Import Builder

class ServiceVariantResource extends Resource
{
    protected static ?string $model = ServiceVariant::class;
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
    // Icon tumpukan list
    protected static ?string $navigationIcon = 'heroicon-o-queue-list';

    // Label di Sidebar
    protected static ?string $navigationLabel = 'Varian Menu';
    
    // Grouping agar rapi di sidebar (Opsional, sesuaikan dengan group Service)
    protected static ?string $navigationGroup = 'Manajemen Menu';
    
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Hidden::make('web_category_id')
                    ->default(session()->get('selected_web_category_id'))
                    ->required(),
                Section::make('Detail Varian')
                    ->schema([
                        // 1. Pilih Menu Induknya (Relasi ke Service)
                        Select::make('service_id')
                            ->label('Menu Induk')
                            ->relationship('service', 'title') // Mengambil judul dari tabel services
                            ->searchable() // Bisa dicari ketik nama
                            ->preload() // Load data di awal
                            ->required()
                            ->columnSpanFull(), // Lebar penuh

                        // 2. Input Nama Varian & Harga
                        Forms\Components\Group::make()
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nama Varian')
                                    ->placeholder('Contoh: Ice / Large / Extra Shot')
                                    ->required(),

                                TextInput::make('price')
                                    ->label('Harga Tambahan')
                                    ->prefix('Rp')
                                    ->numeric()
                                    ->default(0)
                                    ->required(),
                            ])->columns(2), // Berjejer 2 kolom

                        // 3. Status Stok
                        Toggle::make('is_available')
                            ->label('Stok Tersedia?')
                            ->default(true)
                            ->onColor('success')
                            ->offColor('danger'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Kolom Menu Induk
                Tables\Columns\TextColumn::make('service.title')
                    ->label('Menu Induk')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (ServiceVariant $record) => $record->service->category->name ?? '-'), // Tampilkan kategori di bawahnya

                // Kolom Nama Varian
                Tables\Columns\TextColumn::make('name')
                    ->label('Varian')
                    ->searchable()
                    ->badge()
                    ->color('info'),

                // Kolom Harga
                Tables\Columns\TextColumn::make('price')
                    ->label('Harga')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                // Kolom Status (Bisa di-klik langsung)
                Tables\Columns\ToggleColumn::make('is_available')
                    ->label('Stok'),

                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('service_id', 'asc') // Urutkan berdasarkan menu
            ->filters([
                // Filter berdasarkan Menu Induk
                Tables\Filters\SelectFilter::make('service')
                    ->relationship('service', 'title')
                    ->label('Filter Menu'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListServiceVariants::route('/'),
            'create' => Pages\CreateServiceVariant::route('/create'),
            'edit' => Pages\EditServiceVariant::route('/{record}/edit'),
        ];
    }
}