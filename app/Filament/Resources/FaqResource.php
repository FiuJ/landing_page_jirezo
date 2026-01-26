<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FaqResource\Pages;
use App\Models\Faq;
use Filament\Forms;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Toggle;
use Illuminate\Database\Eloquent\Builder; // WAJIB: Tambahan Import Builder

class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;

    // Icon tanda tanya atau chat
    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';
    
    protected static ?string $navigationLabel = 'FAQ (Tanya Jawab)';
    protected static ?int $navigationSort = 4; // Urutan di sidebar (sesuaikan)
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
                Section::make('Pertanyaan & Jawaban')
                    ->schema([
                        TextInput::make('question')
                            ->label('Pertanyaan')
                            ->placeholder('Contoh: Berapa lama proses pengerjaan?')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(), // Agar lebar penuh

                        RichEditor::make('answer')
                            ->label('Jawaban')
                            ->required()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'bulletList',
                                'orderedList',
                                'link',
                            ])
                            ->columnSpanFull(),
                    ]),

                Section::make('Pengaturan Tampilan')
                    ->schema([
                        Forms\Components\Group::make() // Group agar bersebelahan
                            ->schema([
                                Toggle::make('is_active')
                                    ->label('Tampilkan di Website?')
                                    ->default(true)
                                    ->helperText('Jika dimatikan, pertanyaan ini akan disembunyikan.'),

                                TextInput::make('sort_order')
                                    ->label('Urutan')
                                    ->numeric()
                                    ->default(0)
                                    ->helperText('Angka 0 muncul paling atas.'),
                            ])->columns(2),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('question')
                    ->label('Pertanyaan')
                    ->searchable()
                    ->limit(50) // Batasi panjang teks di tabel biar rapi
                    ->wrap(),   // Bungkus teks jika kepanjangan

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable()
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order', 'asc')
            ->filters([
                // Filter status aktif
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
            'index' => Pages\ListFaqs::route('/'),
            'create' => Pages\CreateFaq::route('/create'),
            'edit' => Pages\EditFaq::route('/{record}/edit'),
        ];
    }
}