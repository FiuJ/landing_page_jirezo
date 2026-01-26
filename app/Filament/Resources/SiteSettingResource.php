<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SiteSettingResource\Pages;
use App\Models\SiteSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater; // <--- PENTING: Import Repeater
use Filament\Forms\Get;
use Illuminate\Database\Eloquent\Builder; // WAJIB: Tambahan Import Builder
use Filament\Forms\Components\Hidden; // Import Hidden

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;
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
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationLabel = 'Pengaturan Website';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Hidden::make('web_category_id')
                            ->default(session()->get('selected_web_category_id'))
                            ->required(),
                Tabs::make('Pengaturan')
                    ->tabs([
                        
                        // --- TAB 1: IDENTITAS UTAMA ---
                        Tabs\Tab::make('Identitas & Kontak')
                            ->icon('heroicon-o-building-storefront')
                            ->schema([
                                TextInput::make('site_name')
                                    ->label('Nama Website / Bisnis')
                                    ->required()
                                    ->maxLength(255),

                                TextInput::make('site_tagline')
                                    ->label('Slogan')
                                    ->helperText('Contoh: Authentic Coffee Experience')
                                    ->maxLength(255),

                                Forms\Components\Group::make()->schema([
                                    FileUpload::make('site_logo')
                                        ->label('Logo')
                                        ->image()
                                        ->maxSize(1024)
                                        ->directory('uploads/branding')
                                        ->visibility('public'),

                                    FileUpload::make('site_favicon')
                                        ->label('Favicon')
                                        ->image()
                                        ->avatar()
                                        ->maxSize(512)
                                        ->directory('uploads/branding')
                                        ->visibility('public'),
                                ])->columns(2),

                                Section::make('Kontak & Lokasi')
                                    ->schema([
                                        TextInput::make('whatsapp_number')
                                            ->label('No. WhatsApp')
                                            ->prefix('+62')
                                            ->required()
                                            ->numeric(),

                                        TextInput::make('email_address')->label('Email')->email(),
                                        Textarea::make('address')->label('Alamat Fisik')->rows(2),

                                        Textarea::make('google_maps_embed')
                                            ->label('Embed Google Maps')
                                            ->rows(3)
                                            ->helperText('Paste kode iframe maps di sini.'),
                                    ])->columns(2),
                            ]),

                        // --- TAB BARU: TAMPILAN & BRANDING ---
                        Tabs\Tab::make('Tampilan')
                            ->icon('heroicon-o-paint-brush')
                            ->schema([

                                // 2. MANAJEMEN WARNA (JSON REPEATER)
                                Section::make('Palet Warna Dinamis')
                                    ->description('Atur warna website. Key "primary" dan "secondary" disarankan ada.')
                                    ->schema([
                                        Repeater::make('theme_colors')
                                            ->label('Daftar Warna')
                                            ->schema([
                                                TextInput::make('key')
                                                    ->label('Key (Nama Variable)')
                                                    ->placeholder('primary')
                                                    ->required()
                                                    ->alphaDash() // Hanya huruf, angka, dash
                                                    ->distinct(), // Mencegah nama kembar

                                                ColorPicker::make('value')
                                                    ->label('Kode Warna')
                                                    ->required()
                                                    ->hex(),
                                            ])
                                            ->grid(2)
                                            ->defaultItems(2)
                                            ->addActionLabel('Tambah Warna Baru')
                                            ->reorderableWithButtons(),
                                    ]),
                            ]),

                        // --- TAB 3: HERO BANNER (GAMBAR DEPAN) ---
                        Tabs\Tab::make('Halaman Depan')
                            ->icon('heroicon-o-photo')
                            ->schema([
                                TextInput::make('hero_title')->label('Judul Besar')->required(),
                                Textarea::make('hero_description')->label('Deskripsi Singkat')->rows(3),

                                Section::make('Latar Belakang (Background)')
                                    ->schema([
                                        FileUpload::make('hero_image')
                                            ->label('Prioritas 1: Foto Background')
                                            ->image()
                                            ->directory('uploads/hero')
                                            ->columnSpanFull(),

                                        Section::make('Prioritas 2: Warna / Gradien')
                                            ->description('Muncul jika foto kosong.')
                                            ->schema([
                                                ColorPicker::make('hero_bg_color')
                                                    ->label('Warna Start')
                                                    ->rgba()
                                                    ->default('rgba(17, 24, 39, 1)'),
                                                ColorPicker::make('hero_bg_gradient_end')
                                                    ->label('Warna End')
                                                    ->rgba(),
                                            ])->columns(2),
                                    ]),

                                Forms\Components\Group::make()->schema([
                                    TextInput::make('hero_cta_text')->label('Teks Tombol')->default('Lihat Menu'),
                                    TextInput::make('hero_cta_link')->label('Link Tombol'),
                                ])->columns(2),
                            ]),

                        // --- TAB 4: PENGATURAN KONTEN ---
                        Tabs\Tab::make('Kelola Konten')
                            ->icon('heroicon-o-list-bullet')
                            ->schema([
                                Section::make('Tentang Kami')
                                    ->schema([
                                        Toggle::make('show_about')->label('Tampilkan About?')->live(),
                                        Forms\Components\Group::make()->schema([
                                            TextInput::make('about_title')->required(fn(Get $get) => $get('show_about')),
                                            Forms\Components\RichEditor::make('about_description')->toolbarButtons(['bold', 'italic', 'bulletList']),
                                            FileUpload::make('about_image')->image()->directory('uploads/about'),
                                        ])->visible(fn(Get $get) => $get('show_about')),
                                    ]),

                                Section::make('Fitur Halaman Depan')
                                    ->schema([
                                        Toggle::make('show_services')->label('Tampilkan Menu/Layanan'),
                                        Toggle::make('show_portfolios')->label('Tampilkan Galeri'),
                                        Toggle::make('show_testimonials')->label('Tampilkan Testimoni'),
                                        Toggle::make('show_contact')->label('Tampilkan Kontak'),
                                        Toggle::make('show_faqs')->label('Tampilkan FAQ'),
                                    ])->columns(2),
                            ]),

                        // --- TAB 5: SEO ---
                        Tabs\Tab::make('SEO')
                            ->icon('heroicon-o-globe-alt')
                            ->schema([
                                TextInput::make('meta_keywords'),
                                Textarea::make('meta_description'),
                            ]),

                    ])->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('site_logo')
                    ->label('Logo')
                    ->height(50),

                Tables\Columns\TextColumn::make('site_name')
                    ->label('Nama Website')
                    ->sortable()
                    ->searchable(),

                // Menampilkan Template yang aktif
                Tables\Columns\TextColumn::make('template_view')
                    ->label('Template Aktif')
                    ->badge()
                    ->color('info'),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Update Terakhir')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSiteSettings::route('/'),
            'create' => Pages\CreateSiteSetting::route('/create'),
            'edit' => Pages\EditSiteSetting::route('/{record}/edit'),
        ];
    }

    public static function canCreate(): bool
    {
        // Hanya boleh create jika BELUM ADA setting untuk kategori yang sedang dipilih
        $currentCategoryId = session()->get('selected_web_category_id');

        if (!$currentCategoryId)
            return false; // Safety check

        return !SiteSetting::where('web_category_id', $currentCategoryId)->exists();
    }
}