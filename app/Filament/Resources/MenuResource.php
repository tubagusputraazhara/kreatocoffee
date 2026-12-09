<?php

namespace App\Filament\Resources;

use App\Filament\Exports\MenuExporter;
use App\Filament\Resources\MenuResource\Pages;
use App\Models\Menu;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ExportBulkAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class MenuResource extends Resource
{
    protected static ?string $model = Menu::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationGroup = 'Master Data';
    protected static ?string $navigationLabel = 'Menu';
    protected static ?string $modelLabel = 'Menu';
    protected static ?string $pluralModelLabel = 'Menu';
    protected static ?int $navigationSort = 1;

    public static function kategoriOptions(): array
    {
        $kategori = collect(config('kreato.kategori_menu'))
            ->merge(Menu::query()->distinct()->pluck('kategori'))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return $kategori->combine($kategori)->all();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Informasi Menu')
                ->icon('heroicon-o-clipboard-document-list')
                ->columns(2)
                ->schema([
                    TextInput::make('id_menu')
                        ->label('ID Menu')
                        ->default(fn () => Menu::kodeBerikutnya())
                        ->disabled()
                        ->dehydrated(false)
                        ->helperText('Dibuat otomatis'),

                    TextInput::make('nama_menu')
                        ->label('Nama Menu')
                        ->required()
                        ->maxLength(100)
                        ->unique(ignoreRecord: true),

                    TextInput::make('harga')
                        ->label('Harga')
                        ->numeric()
                        ->minValue(0)
                        ->prefix('Rp')
                        ->required(),

                    Select::make('kategori')
                        ->label('Kategori')
                        ->options(fn () => static::kategoriOptions())
                        ->searchable()
                        ->required()
                        ->createOptionForm([
                            TextInput::make('kategori')->label('Kategori baru')->required()->maxLength(50),
                        ])
                        ->createOptionUsing(fn (array $data) => $data['kategori']),

                    Toggle::make('tersedia')
                        ->label('Tersedia untuk dijual')
                        ->helperText('Matikan jika stok habis: menu disembunyikan dari kasir dan halaman order pelanggan.')
                        ->default(true)
                        ->columnSpanFull(),

                    Textarea::make('deskripsi')
                        ->label('Deskripsi Menu')
                        ->rows(3)
                        ->maxLength(500)
                        ->required()
                        ->columnSpanFull(),
                ]),

            Section::make('Foto Menu')
                ->icon('heroicon-o-photo')
                ->schema([
                    FileUpload::make('gambar')
                        ->label('')
                        ->disk('public')
                        ->directory('menu-images')
                        ->image()
                        ->imageEditor()
                        ->imageCropAspectRatio('1:1')
                        ->maxSize(2048)
                        ->helperText('Format JPG/PNG/WebP, maksimal 2 MB. Disarankan rasio 1:1.'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id_menu')
            ->columns([
                ImageColumn::make('gambar')
                    ->label('')
                    ->disk('public')
                    ->square()
                    ->size(56)
                    // Belum ada foto: tampilkan foto cadangan sesuai jenis menu (kopi/non-kopi/makanan)
                    ->defaultImageUrl(fn (Menu $record) => $record->gambar_cadangan_url),

                TextColumn::make('nama_menu')
                    ->label('Nama Menu')
                    ->weight('bold')
                    ->description(fn (Menu $record) => $record->id_menu)
                    ->searchable()
                    ->sortable(),

                TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    // Warna per jenis: kopi = cokelat, minuman non-kopi = matcha, makanan = karamel
                    ->color(fn (?string $state) => match (Menu::jenisDari($state)) {
                        'non-kopi' => 'success',
                        'makanan'  => 'warning',
                        default    => 'info',
                    })
                    ->sortable(),

                TextColumn::make('harga')
                    ->label('Harga')
                    ->rupiah()
                    ->weight('bold')
                    ->sortable(),

                // Admin bisa langsung tandai habis/tersedia dari tabel
                ToggleColumn::make('tersedia')
                    ->label('Tersedia')
                    ->tooltip('Matikan jika habis: menu hilang dari kasir & halaman order'),

                TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(90)
                    ->wrap() // dibungkus supaya tabel tidak melebar ke samping di laptop
                    ->color('gray')
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('kategori')
                    ->label('Kategori')
                    ->options(fn () => static::kategoriOptions()),
                Tables\Filters\TernaryFilter::make('tersedia')
                    ->label('Ketersediaan')
                    ->trueLabel('Tersedia')
                    ->falseLabel('Habis'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    ExportBulkAction::make()->exporter(MenuExporter::class),
                ]),
            ])
            ->emptyStateHeading('Belum ada menu')
            ->emptyStateDescription('Tambahkan menu pertama agar tampil di kasir & halaman order.')
            ->emptyStateIcon('heroicon-o-clipboard-document-check');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListMenus::route('/'),
            'create' => Pages\CreateMenu::route('/create'),
            'edit'   => Pages\EditMenu::route('/{record}/edit'),
        ];
    }
}
