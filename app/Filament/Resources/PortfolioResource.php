<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PortfolioResource\Pages;
use App\Models\Portfolio;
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
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Set;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder; // WAJIB: Tambahan Import Builder

class PortfolioResource extends Resource
{
    protected static ?string $model = Portfolio::class;

    // Icon kamera atau koper
    protected static ?string $navigationIcon = 'heroicon-o-camera';
    
    protected static ?string $navigationLabel = 'Portfolio / Galeri';
    protected static ?int $navigationSort = 3; // Urutan ke-3 di sidebar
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
                    // --- KOLOM KIRI (Data Proyek) ---
                    Forms\Components\Group::make()
                        ->schema([
                            Section::make('Detail Proyek')
                                ->schema([
                                    TextInput::make('title')
                                        ->label('Judul Proyek')
                                        ->required()
                                        ->placeholder('Contoh: Redesign Website UMKM')
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state))),

                                    TextInput::make('slug')
                                        ->label('Slug URL')
                                        ->disabled()
                                        ->dehydrated()
                                        ->required()
                                        ->unique(Portfolio::class, 'slug', ignoreRecord: true),

                                    Grid::make(2)->schema([
                                        TextInput::make('client_name')
                                            ->label('Nama Klien')
                                            ->placeholder('Contoh: PT. Maju Mundur')
                                            ->prefixIcon('heroicon-m-user'),
                                        
                                        DatePicker::make('project_date')
                                            ->label('Tanggal Pengerjaan')
                                            ->native(false) // Pakai kalender modern Filament
                                            ->displayFormat('d/m/Y'),
                                    ]),

                                    RichEditor::make('description')
                                        ->label('Deskripsi Pengerjaan')
                                        ->toolbarButtons(['bold', 'italic', 'bulletList', 'link']),
                                ]),
                        ])->columnSpan(2),

                    // --- KOLOM KANAN (Gambar & Status) ---
                    Forms\Components\Group::make()
                        ->schema([
                            Section::make('Media')
                                ->schema([
                                    FileUpload::make('image')
                                        ->label('Foto Dokumentasi')
                                        ->image()
                                        ->directory('uploads/portfolios')
                                        ->visibility('public')
                                        ->imageEditor()
                                        ->required() // Wajib ada sesuai schema
                                        ->maxSize(4096) // 4MB
                                        ->helperText('Format: JPG/PNG. Max: 4MB.'),
                                ]),

                            Section::make('Publikasi')
                                ->schema([
                                    Toggle::make('is_active')
                                        ->label('Tampilkan di Web?')
                                        ->default(true),
                                    
                                    TextInput::make('sort_order')
                                        ->label('Urutan')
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
                Tables\Columns\ImageColumn::make('image')
                    ->label('Foto')
                    ->square(), // Tampilan kotak agar lebih jelas

                Tables\Columns\TextColumn::make('title')
                    ->label('Judul Proyek')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('client_name')
                    ->label('Klien')
                    ->searchable()
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('project_date')
                    ->label('Tanggal')
                    ->date('d M Y') // Format: 20 Jan 2026
                    ->sortable(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable()
                    ->alignCenter(),
            ])
            ->defaultSort('sort_order', 'asc')
            ->filters([
                Tables\Filters\Filter::make('active')
                    ->query(fn ($query) => $query->where('is_active', true))
                    ->label('Hanya yang Aktif'),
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
            'index' => Pages\ListPortfolios::route('/'),
            'create' => Pages\CreatePortfolio::route('/create'),
            'edit' => Pages\EditPortfolio::route('/{record}/edit'),
        ];
    }
}