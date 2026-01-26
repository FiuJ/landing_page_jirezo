<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages;
use App\Models\Service;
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
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Repeater; // Tambahan import
use Filament\Forms\Set;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder; // WAJIB: Tambahan Import Builder

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationLabel = 'Daftar Layanan / Menu';
    protected static ?int $navigationSort = 2;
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
                Hidden::make('web_category_id')
                    ->default(session()->get('selected_web_category_id'))
                    ->required(),
                Grid::make(3)->schema([
                    // --- KOLOM KIRI (Konten Utama - Lebar 2) ---
                    Forms\Components\Group::make()
                        ->schema([
                            Section::make('Informasi Dasar')
                                ->schema([
                                    TextInput::make('title')
                                        ->label('Nama Layanan / Menu')
                                        ->required()
                                        ->placeholder('Contoh: Kopi Susu Gula Aren')
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state))),

                                    TextInput::make('slug')
                                        ->label('Slug URL')
                                        ->disabled()
                                        ->dehydrated()
                                        ->required()
                                        ->unique(Service::class, 'slug', ignoreRecord: true),

                                    Forms\Components\Select::make('category_id')
                                        ->label('Kategori Menu')
                                        ->relationship('category', 'name')
                                        ->searchable()
                                        ->preload()
                                        ->createOptionForm([
                                            Forms\Components\TextInput::make('name')
                                                ->label('Nama Kategori')
                                                ->required()
                                                ->live(onBlur: true)
                                                ->afterStateUpdated(fn($set, $state) => $set('slug', \Illuminate\Support\Str::slug($state))),
                                            Forms\Components\TextInput::make('slug')->required(),
                                            Forms\Components\FileUpload::make('image')
                                                ->label('Foto Kategori')
                                                ->image()
                                                ->directory('uploads/categories')
                                                ->visibility('public'),
                                            Forms\Components\Toggle::make('show_image')->default(true),
                                            Forms\Components\Toggle::make('is_active')->default(true),
                                        ])
                                        ->required(),

                                    TextInput::make('price')
                                        ->label('Harga Dasar')
                                        ->prefix('Rp')
                                        ->numeric()
                                        ->placeholder('0')
                                        ->helperText('Harga utama sebelum varian.'),
                                ]),

                            // --- BAGIAN BARU: VARIAN MENU (REPEATER) ---
                            Section::make('Varian Menu (Opsional)')
                                ->description('Tambahkan opsi seperti Ukuran (Regular/Large) atau Jenis (Hot/Ice).')
                                ->schema([
                                    Repeater::make('variants') // Pastikan relasi 'variants' ada di Model Service
                                        ->relationship()
                                        ->schema([
                                            TextInput::make('name')
                                                ->label('Nama Varian')
                                                ->placeholder('Contoh: Large / Ice / Extra Shot')
                                                ->required(),

                                            TextInput::make('price')
                                                ->label('Harga')
                                                ->prefix('Rp')
                                                ->numeric()
                                                ->default(0)
                                                ->required()
                                                ->helperText('Harga varian ini.'),

                                            Toggle::make('is_available')
                                                ->label('Stok Ada')
                                                ->default(true),
                                        ])
                                        ->columns(3) // Agar input berjejer ke samping
                                        ->grid(1) // 1 baris per item
                                        ->defaultItems(0) // Default tidak ada varian
                                        ->addActionLabel('Tambah Varian'),
                                ]),
                            // ------------------------------------------

                            Section::make('Deskripsi')
                                ->schema([
                                    Textarea::make('short_description')
                                        ->label('Deskripsi Singkat')
                                        ->rows(2)
                                        ->maxLength(255),

                                    RichEditor::make('full_description')
                                        ->label('Penjelasan Lengkap')
                                        ->toolbarButtons([
                                            'bold',
                                            'italic',
                                            'bulletList',
                                            'orderedList',
                                            'link',
                                            'h2',
                                            'h3'
                                        ])
                                        ->fileAttachmentsDirectory('uploads/services/content'),
                                ]),
                        ])->columnSpan(2),

                    // --- KOLOM KANAN (Gambar & Setting - Lebar 1) ---
                    Forms\Components\Group::make()
                        ->schema([
                            Section::make('Media')
                                ->schema([
                                    FileUpload::make('icon')
                                        ->label('Gambar / Icon')
                                        ->image()
                                        ->directory('uploads/services')
                                        ->visibility('public')
                                        ->imageEditor()
                                        ->maxSize(2048),
                                ]),

                            Section::make('Status & Urutan')
                                ->schema([
                                    Toggle::make('is_active')
                                        ->label('Tampilkan di Website?')
                                        ->default(true),

                                    TextInput::make('sort_order')
                                        ->label('Urutan Tampil')
                                        ->numeric()
                                        ->default(0),
                                ]),
                        ])->columnSpan(1),
                ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('icon')
                    ->label('Image')
                    ->circular(),

                Tables\Columns\TextColumn::make('title')
                    ->label('Nama Layanan')
                    ->searchable()
                    ->sortable()
                    ->description(fn(Service $record): string => $record->slug ?? '-'),

                Tables\Columns\TextColumn::make('category.name')
                    ->label('Kategori')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                Tables\Columns\TextColumn::make('price')
                    ->label('Harga')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                // Opsional: Menampilkan jumlah varian di tabel
                Tables\Columns\TextColumn::make('variants_count')
                    ->counts('variants')
                    ->label('Varian')
                    ->badge()
                    ->color('success'),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable()
                    ->alignCenter(),
            ])
            ->defaultSort('sort_order', 'asc')
            ->filters([
                Tables\Filters\Filter::make('active_only')
                    ->query(fn($query) => $query->where('is_active', true))
                    ->label('Hanya yang Aktif'),

                Tables\Filters\SelectFilter::make('category')
                    ->relationship('category', 'name')
                    ->label('Filter Kategori'),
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListServices::route('/'),
            'create' => Pages\CreateService::route('/create'),
            'edit' => Pages\EditService::route('/{record}/edit'),
        ];
    }


}