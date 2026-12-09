<?php

namespace App\Filament\Resources;

use App\Filament\Exports\PembelianBahanBakuExporter;
use App\Filament\Resources\PembelianBahanBakuResource\Pages;
use App\Models\BahanBaku;
use App\Models\PembelianBahanBaku;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Actions\ExportAction;
use Filament\Tables\Actions\ExportBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PembelianBahanBakuResource extends Resource
{
    protected static ?string $model = PembelianBahanBaku::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationLabel = 'Pembelian Bahan Baku';
    protected static ?string $navigationGroup = 'Transaksi';
    protected static ?string $modelLabel = 'Pembelian Bahan Baku';
    protected static ?string $pluralModelLabel = 'Pembelian Bahan Baku';
    protected static ?int $navigationSort = 3;

    private static function hitungTotal(Get $get, Set $set): void
    {
        $set('total_harga', (int) $get('jumlah') * (float) $get('harga_satuan'));
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Faktur Pembelian')
                ->description('Stok bahan baku bertambah otomatis & jurnal pembelian dibuat setelah disimpan.')
                ->icon('heroicon-o-document-text')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('no_faktur')
                        ->label('No. Faktur')
                        ->default(fn () => PembelianBahanBaku::getKodeFaktur())
                        ->disabled()
                        ->dehydrated(false)
                        ->helperText('Dibuat otomatis'),

                    Forms\Components\DateTimePicker::make('tgl')
                        ->label('Tanggal Pembelian')
                        ->default(now())
                        ->native(false)
                        ->required(),

                    Forms\Components\Select::make('bahanBaku_id')
                        ->label('Bahan Baku')
                        ->options(fn () => BahanBaku::orderBy('nama_bahan')->pluck('nama_bahan', 'id'))
                        ->searchable()
                        ->preload()
                        ->required()
                        ->live()
                        ->afterStateUpdated(function ($state, Get $get, Set $set) {
                            if ($bahan = BahanBaku::find($state)) {
                                $set('harga_satuan', (float) $bahan->harga);
                                self::hitungTotal($get, $set);
                            }
                        })
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('jumlah')
                        ->label('Jumlah')
                        ->numeric()
                        ->minValue(1)
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Get $get, Set $set) => self::hitungTotal($get, $set)),

                    Forms\Components\TextInput::make('harga_satuan')
                        ->label('Harga Satuan')
                        ->numeric()
                        ->minValue(0)
                        ->prefix('Rp')
                        ->required()
                        ->live(onBlur: true)
                        ->afterStateUpdated(fn (Get $get, Set $set) => self::hitungTotal($get, $set)),

                    Forms\Components\TextInput::make('total_harga')
                        ->label('Total Harga')
                        ->numeric()
                        ->prefix('Rp')
                        ->disabled()
                        ->dehydrated(false)
                        ->helperText('Jumlah × Harga Satuan (dihitung ulang otomatis saat disimpan)')
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('tgl', 'desc')
            ->columns([
                TextColumn::make('no_faktur')
                    ->label('No. Faktur')
                    ->weight('bold')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('tgl')
                    ->label('Tanggal')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),

                TextColumn::make('bahanBaku.nama_bahan')
                    ->label('Bahan Baku')
                    ->placeholder('Bahan dihapus')
                    ->searchable(),

                TextColumn::make('jumlah')
                    ->label('Qty')
                    ->formatStateUsing(fn ($state, $record) => $state . ' ' . ($record->bahanBaku?->satuan ?? '')),

                TextColumn::make('harga_satuan')
                    ->label('Harga Satuan')
                    ->rupiah()
                    ->sortable(),

                TextColumn::make('total_harga')
                    ->label('Total Bayar')
                    ->rupiah()
                    ->weight('bold')
                    ->color('danger')
                    ->sortable()
                    ->summarize(Tables\Columns\Summarizers\Sum::make()->label('Total')->rupiah()),
            ])
            ->filters([
                Tables\Filters\Filter::make('bulan_ini')
                    ->label('Bulan ini')
                    ->query(fn ($query) => $query->whereMonth('tgl', now()->month)->whereYear('tgl', now()->year)),
            ])
            ->headerActions([
                // Semua unduhan dikumpulkan di satu tombol supaya kepala tabel tidak ramai
                Tables\Actions\ActionGroup::make([
                    ExportAction::make()
                        ->icon('heroicon-o-table-cells')
                        ->label('Excel / CSV')
                        ->exporter(PembelianBahanBakuExporter::class),

                    Action::make('downloadPdf')
                        ->label('PDF')
                        ->icon('heroicon-o-document-arrow-down')
                        ->action(function () {
                            $pdf = Pdf::loadView('pdf.pembelian-bahan-baku', [
                                'pembelianBahanBakus' => PembelianBahanBaku::with('bahanBaku')->orderBy('tgl')->get(),
                            ]);

                            return response()->streamDownload(fn () => print($pdf->output()), 'data-pembelian-bahan-baku.pdf');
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
                    ExportBulkAction::make()->exporter(PembelianBahanBakuExporter::class),
                ]),
            ])
            ->emptyStateHeading('Belum ada pembelian bahan baku')
            ->emptyStateIcon('heroicon-o-shopping-cart');
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPembelianBahanBakus::route('/'),
            'create' => Pages\CreatePembelianBahanBaku::route('/create'),
            'edit'   => Pages\EditPembelianBahanBaku::route('/{record}/edit'),
        ];
    }
}
