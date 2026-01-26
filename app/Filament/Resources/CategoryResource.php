<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Set;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder; // WAJIB: Tambahan Import Builder

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';
    protected static ?string $navigationLabel = 'Kategori Menu';
    protected static ?int $navigationSort = 1;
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
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // TAMBAHKAN INI AGAR DATA TIDAK HILANG SAAT DISAVE
                Hidden::make('web_category_id')
                    ->default(session()->get('selected_web_category_id'))
                    ->required(),
                Grid::make(3)->schema([
                    // --- KOLOM KIRI (Data Teks) ---
                    Forms\Components\Group::make()
                        ->schema([
                            Section::make('Detail Kategori')
                                ->schema([
                                    TextInput::make('name')
                                        ->label('Nama Kategori')
                                        ->required()
                                        ->placeholder('Contoh: Signature Coffee')
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),

                                    TextInput::make('slug')
                                        ->disabled()
                                        ->dehydrated()
                                        ->required()
                                        ->unique(Category::class, 'slug', ignoreRecord: true),
                                ]),

                            Section::make('Status Kategori')
                                ->schema([
                                    Toggle::make('is_active')
                                        ->label('Aktifkan Kategori Ini?')
                                        ->helperText('Jika mati, seluruh menu di dalamnya akan hilang.')
                                        ->default(true),
                                ]),
                        ])->columnSpan(2),

                    // --- KOLOM KANAN (Gambar & Tampilan) ---
                    Forms\Components\Group::make()
                        ->schema([
                            Section::make('Media & Tampilan')
                                ->schema([
                                    FileUpload::make('image')
                                        ->label('Foto Kategori')
                                        ->image()
                                        ->directory('uploads/categories')
                                        ->visibility('public')
                                        ->imageEditor()
                                        ->maxSize(2048),

                                    Toggle::make('show_image')
                                        ->label('Tampilkan Gambar?')
                                        ->helperText('Matikan jika hanya ingin menampilkan Judul saja di website.')
                                        ->default(true),
                                ]),
                        ])->columnSpan(1),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Cover')
                    ->circular(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Kategori')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('services_count')
                    ->counts('services')
                    ->label('Jml Item')
                    ->badge()
                    ->color('primary'),

                // Indikator apakah Gambar Ditampilkan
                Tables\Columns\IconColumn::make('show_image')
                    ->label('Gbr Tampil')
                    ->boolean()
                    ->trueIcon('heroicon-s-photo')
                    ->falseIcon('heroicon-o-no-symbol')
                    ->color(fn(bool $state): string => $state ? 'success' : 'gray'),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),
            ])
            ->filters([])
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCategories::route('/'),
            'create' => Pages\CreateCategory::route('/create'),
            'edit' => Pages\EditCategory::route('/{record}/edit'),
        ];
    }
}