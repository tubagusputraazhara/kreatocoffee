<?php

namespace App\Filament\Resources;

use App\Filament\Exports\BahanBakuExporter;
use App\Filament\Resources\BahanBakuResource\Pages;
use App\Models\BahanBaku;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ExportAction;
use Filament\Tables\Actions\ExportBulkAction;
use Filament\Tables\Table;

class BahanBakuResource extends Resource
{
    protected static ?string $model = BahanBaku::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationLabel = 'Bahan Baku';
    protected static ?string $navigationGroup = 'Master Data';
    protected static ?string $modelLabel = 'Bahan Baku';
    protected static ?string $pluralModelLabel = 'Bahan Baku';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Bahan Baku')
                ->description('ID bahan dibuat otomatis (B001, B002, ...).')
                ->icon('heroicon-o-cube')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('nama_bahan')
                        ->label('Nama Bahan')
                        ->required()
                        ->maxLength(255),

                    Forms\Components\TextInput::make('kategori')
                        ->label('Kategori')
                        ->placeholder('Contoh: Kopi, Susu, Sirup')
                        ->datalist(fn () => BahanBaku::query()->distinct()->pluck('kategori')->all())
                        ->required()
                        ->maxLength(100),

                    Forms\Components\Select::make('satuan')
                        ->label('Satuan')
                        ->options([
                            'gram'  => 'Gram',
                            'kg'    => 'Kg',
                            'ml'    => 'ml',
                            'liter' => 'Liter',
                            'pcs'   => 'Pcs',
                            'pack'  => 'Pack',
                            'box'   => 'Box',
                        ])
                        ->searchable()
                        ->required(),

                    Forms\Components\TextInput::make('stok')
                        ->label('Stok Awal')
                        ->numeric()
                        ->minValue(0)
                        ->default(0)
                        ->required()
                        ->helperText('Stok bertambah otomatis saat ada Pembelian Bahan Baku.'),

                    Forms\Components\TextInput::make('harga')
                        ->label('Harga per Satuan')
                        ->numeric()
                        ->minValue(0)
                        ->prefix('Rp')
                        ->required(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id')
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->badge()
                    ->color('gray')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('nama_bahan')
                    ->label('Nama Bahan')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('kategori')
                    ->badge()
                    ->color('primary')
                    ->searchable(),

                Tables\Columns\TextColumn::make('stok')
                    ->label('Stok')
                    ->sortable()
                    ->badge()
                    ->formatStateUsing(fn ($state, $record) => number_format($state, 0, ',', '.') . ' ' . $record->satuan)
                    ->color(fn ($state) => match (true) {
                        $state <= 0  => 'danger',
                        $state < 10  => 'warning',
                        default      => 'success',
                    }),

                Tables\Columns\TextColumn::make('harga')
                    ->label('Harga / Satuan')
                    ->rupiah()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\Filter::make('stok_menipis')
                    ->label('Stok menipis (< 10)')
                    ->query(fn ($query) => $query->where('stok', '<', 10)),
            ])
            ->headerActions([
                // Semua unduhan dikumpulkan di satu tombol supaya kepala tabel tidak ramai
                Tables\Actions\ActionGroup::make([
                    ExportAction::make()
                        ->icon('heroicon-o-table-cells')
                        ->label('Excel / CSV')
                        ->exporter(BahanBakuExporter::class),

                    Action::make('downloadPdf')
                        ->label('PDF')
                        ->icon('heroicon-o-document-arrow-down')
                        ->action(function () {
                            $pdf = Pdf::loadView('pdf.bahan-baku', ['bahanBakus' => BahanBaku::orderBy('id')->get()]);

                            return response()->streamDownload(fn () => print($pdf->output()), 'data-bahan-baku.pdf');
                        }),
                ])
                    ->label('Ekspor')
                    ->icon('heroicon-m-arrow-down-tray')
                    ->color('gray')
                    ->button(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    ExportBulkAction::make()->exporter(BahanBakuExporter::class),
                ]),
            ])
            ->emptyStateHeading('Belum ada bahan baku')
            ->emptyStateIcon('heroicon-o-cube');
    }

    public static function getNavigationBadge(): ?string
    {
        $menipis = static::getModel()::where('stok', '<', 10)->count();

        return $menipis > 0 ? (string) $menipis : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Bahan baku dengan stok menipis';
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListBahanBakus::route('/'),
            'create' => Pages\CreateBahanBaku::route('/create'),
            'edit'   => Pages\EditBahanBaku::route('/{record}/edit'),
        ];
    }
}
