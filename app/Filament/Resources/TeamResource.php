<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeamResource\Pages;
use App\Models\Team;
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
use Filament\Forms\Components\Repeater; // Untuk JSON Sosmed
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Builder; // WAJIB: Tambahan Import Builder

class TeamResource extends Resource
{
    protected static ?string $model = Team::class;

    // Icon orang banyak (users)
    protected static ?string $navigationIcon = 'heroicon-o-users';
    
    protected static ?string $navigationLabel = 'Manajemen Tim';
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
                    // --- KOLOM KIRI (Profil) ---
                    Forms\Components\Group::make()
                        ->schema([
                            Section::make('Profil Anggota')
                                ->schema([
                                    TextInput::make('name')
                                        ->label('Nama Lengkap')
                                        ->required()
                                        ->maxLength(255),

                                    TextInput::make('position')
                                        ->label('Jabatan / Posisi')
                                        ->required()
                                        ->placeholder('Contoh: Head Chef / Marketing Manager')
                                        ->maxLength(255),

                                    FileUpload::make('photo')
                                        ->label('Foto Profil')
                                        ->image()
                                        ->avatar() // Crop jadi bulat
                                        ->directory('uploads/teams')
                                        ->visibility('public')
                                        ->imageEditor(),

                                    Textarea::make('bio')
                                        ->label('Biografi Singkat')
                                        ->rows(3)
                                        ->maxLength(500),
                                ]),
                        ])->columnSpan(2),

                    // --- KOLOM KANAN (Sosmed & Status) ---
                    Forms\Components\Group::make()
                        ->schema([
                            Section::make('Social Media')
                                ->description('Tambahkan link profil sosial media.')
                                ->schema([
                                    // REPEATER: Menangani kolom JSON 'social_links'
                                    Repeater::make('social_links')
                                        ->label('Daftar Sosmed')
                                        ->schema([
                                            Select::make('platform')
                                                ->options([
                                                    'instagram' => 'Instagram',
                                                    'linkedin'  => 'LinkedIn',
                                                    'twitter'   => 'Twitter / X',
                                                    'facebook'  => 'Facebook',
                                                    'youtube'   => 'YouTube',
                                                    'email'     => 'Email',
                                                ])
                                                ->required(),
                                            
                                            TextInput::make('url')
                                                ->label('Link URL')
                                                ->url() // Validasi harus format URL
                                                ->required()
                                                ->placeholder('https://...'),
                                        ])
                                        ->itemLabel(fn (array $state): ?string => $state['platform'] ?? null) // Label item pakai nama platform
                                        ->collapsible(), // Bisa dilipat biar rapi
                                ]),

                            Section::make('Status')
                                ->schema([
                                    Toggle::make('is_active')
                                        ->label('Tampilkan?')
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
                Tables\Columns\ImageColumn::make('photo')
                    ->label('Foto')
                    ->circular(), // Bulat

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('position')
                    ->label('Jabatan')
                    ->searchable()
                    ->color('gray'),

                // Menghitung jumlah sosmed yang dimiliki
                Tables\Columns\TextColumn::make('social_links')
                    ->label('Sosmed')
                    ->formatStateUsing(fn ($state) => count($state ?? []) . ' Akun')
                    ->badge()
                    ->color('info'),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
            ])
            ->defaultSort('sort_order', 'asc')
            ->filters([
                Tables\Filters\Filter::make('active')
                    ->query(fn ($query) => $query->where('is_active', true)),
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
            'index' => Pages\ListTeams::route('/'),
            'create' => Pages\CreateTeam::route('/create'),
            'edit' => Pages\EditTeam::route('/{record}/edit'),
        ];
    }
}