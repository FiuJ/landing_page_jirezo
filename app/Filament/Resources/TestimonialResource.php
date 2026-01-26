<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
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
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder; // WAJIB: Tambahan Import Builder

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    // Icon chat bubble / komentar
    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    
    protected static ?string $navigationLabel = 'Testimoni Klien';
    protected static ?int $navigationSort = 4; // Urutan di sidebar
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
                    // --- KOLOM KIRI (Isi Testimoni) ---
                    Forms\Components\Group::make()
                        ->schema([
                            Section::make('Konten Ulasan')
                                ->schema([
                                    Textarea::make('content')
                                        ->label('Kata Mereka')
                                        ->required()
                                        ->rows(4)
                                        ->placeholder('Contoh: Kopinya enak banget, suasananya juga cozy buat kerja!')
                                        ->maxLength(500),

                                    Select::make('rating')
                                        ->label('Rating Bintang')
                                        ->options([
                                            1 => '⭐ (1) Buruk',
                                            2 => '⭐⭐ (2) Kurang',
                                            3 => '⭐⭐⭐ (3) Cukup',
                                            4 => '⭐⭐⭐⭐ (4) Bagus',
                                            5 => '⭐⭐⭐⭐⭐ (5) Sempurna',
                                        ])
                                        ->default(5)
                                        ->required()
                                        ->native(false),
                                ]),
                        ])->columnSpan(2),

                    // --- KOLOM KANAN (Profil Pengulas) ---
                    Forms\Components\Group::make()
                        ->schema([
                            Section::make('Profil Pelanggan')
                                ->schema([
                                    FileUpload::make('avatar')
                                        ->label('Foto Profil')
                                        ->image()
                                        ->avatar()
                                        ->directory('uploads/testimonials')
                                        ->visibility('public')
                                        ->imageEditor(),

                                    TextInput::make('name')
                                        ->label('Nama Lengkap')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('role')
                                        ->label('Status / Jabatan')
                                        ->placeholder('Contoh: Mahasiswa / CEO')
                                        ->maxLength(255),
                                ]),

                            Section::make('Opsi Tampilan')
                                ->schema([
                                    Toggle::make('is_featured')
                                        ->label('Highlight?')
                                        ->helperText('Tampilkan di posisi spesial / paling atas.')
                                        ->default(false),
                                    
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
                Tables\Columns\ImageColumn::make('avatar')
                    ->label('Foto')
                    ->circular(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->description(fn (Testimonial $record): string => $record->role ?? '-'),

                Tables\Columns\TextColumn::make('rating')
                    ->label('Rating')
                    ->formatStateUsing(fn (string $state): string => str_repeat('⭐', $state)) // Ubah angka 5 jadi ⭐⭐⭐⭐⭐
                    ->sortable(),
                
                Tables\Columns\IconColumn::make('is_featured')
                    ->label('Highlight')
                    ->boolean()
                    ->trueIcon('heroicon-s-star')
                    ->falseIcon('heroicon-o-star')
                    ->color(fn (bool $state): string => $state ? 'warning' : 'gray'),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable()
                    ->alignCenter(),
            ])
            ->defaultSort('sort_order', 'asc')
            ->filters([
                Tables\Filters\Filter::make('featured')
                    ->query(fn ($query) => $query->where('is_featured', true))
                    ->label('Hanya Highlight'),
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
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}