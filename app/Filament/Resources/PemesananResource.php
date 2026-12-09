<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PemesananResource\Pages;
use App\Models\Pemesanan;
use App\Models\Pelanggan;
use App\Models\Menu;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;

class PemesananResource extends Resource
{
    protected static ?string $model = Pemesanan::class;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationLabel = 'Pemesanan';
    protected static ?string $navigationGroup = 'Transaksi';
    protected static ?string $modelLabel = 'Pemesanan';
    protected static ?string $pluralModelLabel = 'Pemesanan';
    protected static ?int $navigationSort = 1;

    /**
     * Hitung subtotal 1 item lalu total seluruh pesanan (dipanggil dari dalam repeater).
     */
    public static function hitungItem(Get $get, Set $set): void
    {
        $set('subtotal', (float) $get('harga_satuan') * max(1, (int) $get('qty')));

        $items = $get('../../details') ?? [];
        $set('../../total_harga', collect($items)->sum(
            fn ($i) => (float) ($i['harga_satuan'] ?? 0) * max(1, (int) ($i['qty'] ?? 1))
        ));
    }

    public static function hitungTotal(array $items, Set $set): void
    {
        $set('total_harga', collect($items)->sum(
            fn ($i) => (float) ($i['harga_satuan'] ?? 0) * max(1, (int) ($i['qty'] ?? 1))
        ));
    }

    /**
     * Pastikan nama menu, qty & subtotal konsisten sebelum disimpan ke detail_pemesanan.
     */
    public static function normalisasiItem(array $data): array
    {
        $menu = Menu::find($data['id_menu'] ?? null);

        $data['nama_menu']    = $menu?->nama_menu ?? ($data['nama_menu'] ?? '-');
        $data['harga_satuan'] = (float) ($data['harga_satuan'] ?? $menu?->harga ?? 0);
        $data['qty']          = max(1, (int) ($data['qty'] ?? 1));
        $data['subtotal']     = $data['harga_satuan'] * $data['qty'];

        return $data;
    }

    public static function getNavigationBadge(): ?string
    {
        $aktif = static::getModel()::where('status_pesanan', 'diproses')->where('status', '!=', 'batal')->count();

        return $aktif > 0 ? (string) $aktif : null;
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Pesanan yang sedang diproses';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Section::make('Data Pemesanan')
                ->description('Informasi pelanggan, meja, dan kode pesanan')
                ->icon('heroicon-o-clipboard-document-list')
                ->schema([
                    // ✅ Grid 4 kolom: tambahan field jenis_pemesanan dari teman
                    Grid::make(4)->schema([
                        // Kode dibuat otomatis oleh model setelah disimpan: ORD-<nomor>-M<meja> / -BP
                        TextInput::make('kode_pemesanan')
                            ->label('Kode Pemesanan')
                            ->placeholder('Otomatis, mis. ORD-12-M7')
                            ->readOnly()
                            ->dehydrated(fn (?string $state) => filled($state))
                            ->unique(ignoreRecord: true),

                        Select::make('nama_pemesan')
                            ->label('Pelanggan')
                            ->options(fn (?Pemesanan $record) => Pelanggan::orderBy('nama_pelanggan')->get()
                                ->mapWithKeys(fn ($p) => [$p->nama_pelanggan => '#' . $p->id . ' - ' . $p->nama_pelanggan])
                                // pesanan lama dari halaman order QR memakai nama bebas
                                ->when($record?->nama_pemesan, fn ($c, $nama) => $c->union([$nama => $nama])))
                            ->searchable()
                            ->required(),

                        // ✅ Tambahan dari teman: jenis pemesanan (Dine In / Take Away)
                        Select::make('jenis_pemesanan')
                            ->label('Jenis Pemesanan')
                            ->options([
                                'dine_in'   => 'Dine In',
                                'take_away' => 'Take Away',
                            ])
                            ->default('dine_in')
                            ->reactive()
                            ->required(),

                        // ✅ no_meja sekarang conditional: hanya tampil jika bukan take_away
                        TextInput::make('no_meja')
                            ->label('No Meja')
                            ->visible(fn (Get $get) => $get('jenis_pemesanan') !== 'take_away')
                            ->required(fn (Get $get) => $get('jenis_pemesanan') !== 'take_away'),
                    ]),

                    Grid::make(2)->schema([
                        TextInput::make('no_wa')
                            ->label('No. WhatsApp')
                            ->tel()
                            ->nullable(),

                        TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->nullable(),
                    ]),
                ])
                ->collapsible(),

            Section::make('Item Pesanan')
                ->description('Tambahkan menu yang dipesan, harga dan total dihitung otomatis')
                ->icon('heroicon-o-shopping-cart')
                ->schema([
                    Repeater::make('details')
                        ->relationship('details')
                        ->label('')
                        ->schema([
                            Grid::make(12)->schema([
                                Select::make('id_menu')
                                    ->label('Menu')
                                    ->options(fn () => Menu::orderBy('nama_menu')->pluck('nama_menu', 'id_menu'))
                                    ->searchable()
                                    ->live()
                                    ->columnSpan(5)
                                    ->afterStateUpdated(function ($state, Get $get, Set $set) {
                                        if ($item = Menu::find($state)) {
                                            $set('nama_menu', $item->nama_menu);
                                            $set('harga_satuan', (float) $item->harga);
                                        }
                                        static::hitungItem($get, $set);
                                    })
                                    ->required(),

                                TextInput::make('nama_menu')
                                    ->hidden()
                                    ->dehydrated(),

                                TextInput::make('harga_satuan')
                                    ->label('Harga Satuan')
                                    ->numeric()
                                    ->minValue(0)
                                    ->prefix('Rp')
                                    ->live(onBlur: true)
                                    ->columnSpan(3)
                                    ->afterStateUpdated(fn (Get $get, Set $set) => static::hitungItem($get, $set))
                                    ->required(),

                                TextInput::make('qty')
                                    ->label('Qty')
                                    ->numeric()
                                    ->minValue(1)
                                    ->default(1)
                                    ->live(onBlur: true)
                                    ->columnSpan(2)
                                    ->afterStateUpdated(fn (Get $get, Set $set) => static::hitungItem($get, $set))
                                    ->required(),

                                TextInput::make('subtotal')
                                    ->label('Subtotal')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->readOnly()
                                    ->columnSpan(2),
                            ]),
                        ])
                        // Nilai selalu dihitung ulang di server sebelum disimpan
                        ->mutateRelationshipDataBeforeCreateUsing(fn (array $data) => static::normalisasiItem($data))
                        ->mutateRelationshipDataBeforeSaveUsing(fn (array $data) => static::normalisasiItem($data))
                        ->deleteAction(
                            fn ($action) => $action->after(fn (Get $get, Set $set) => static::hitungTotal($get('details') ?? [], $set))
                        )
                        ->addActionLabel('+ Tambah Item')
                        ->collapsible()
                        ->defaultItems(1)
                        ->minItems(1)
                        ->required(),
                ]),

            Section::make('Status')
                ->icon('heroicon-o-credit-card')
                ->schema([
                    Grid::make(3)->schema([
                        TextInput::make('total_harga')
                            ->label('Total Harga')
                            ->numeric()
                            ->prefix('Rp')
                            ->readOnly()
                            ->default(0)
                            ->helperText('Dihitung otomatis dari item pesanan'),

                        // ✅ Status pembayaran (versi main — nilai belum_lunas/lunas/batal dipertahankan)
                        Select::make('status')
                            ->label('Status Pembayaran')
                            ->options([
                                'belum_lunas' => 'Belum Lunas',
                                'lunas'       => 'Lunas',
                                'batal'       => 'Batal',
                            ])
                            ->default('belum_lunas')
                            ->required(),

                        // ✅ Status pesanan (versi main — field name status_pesanan dipertahankan)
                        Select::make('status_pesanan')
                            ->label('Status Pesanan')
                            ->options([
                                'diproses'   => 'Sedang Dimasak',
                                'diantarkan' => 'Sudah Diantarkan',
                                'selesai'    => 'Selesai',
                            ])
                            ->default('diproses'),
                    ]),

                    Textarea::make('catatan')
                        ->label('Catatan')
                        ->helperText('Metode pembayaran (CASH/QRIS) bisa dituliskan di sini')
                        ->columnSpanFull(),
                ]),
        ]);
    }

    /** [label, warna, ikon] badge status proses, dengan memperhatikan status bayar */
    protected static function tampilanProses(?string $state, Pemesanan $record): array
    {
        if ($record->status === 'batal') {
            return ['Dibatalkan', 'gray', 'heroicon-o-x-circle'];
        }
        if ($record->status === 'belum_lunas' && ($state ?? 'diproses') === 'diproses') {
            return ['Menunggu bayar', 'gray', 'heroicon-o-clock'];
        }

        return match ($state) {
            'diproses'   => ['Sedang Dimasak', 'warning', 'heroicon-o-fire'],
            'diantarkan' => ['Sudah Diantarkan', 'info', 'heroicon-o-truck'],
            'selesai'    => ['Selesai', 'success', 'heroicon-o-check-circle'],
            default      => [(string) $state, 'gray', 'heroicon-o-question-mark-circle'],
        };
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_pemesanan')
                    ->label('ID')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('kode_pemesanan')
                    ->label('Kode')
                    ->weight('bold')
                    ->color('primary')
                    ->searchable()
                    ->copyable()
                    ->description(fn ($record) => $record->created_at?->translatedFormat('d M Y, H:i')),

                // ✅ Tambahan dari teman: kolom jenis pemesanan (Dine In / Take Away)
                TextColumn::make('jenis_pemesanan')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state === 'take_away' ? 'Take Away' : 'Dine In')
                    ->icon(fn ($state) => $state === 'take_away'
                        ? 'heroicon-o-shopping-bag'
                        : 'heroicon-o-building-storefront')
                    ->color(fn ($state) => $state === 'take_away' ? 'warning' : 'info')
                    ->toggleable(isToggledHiddenByDefault: true),

                // ✅ no_meja handle kasus take_away (tambahan dari teman)
                TextColumn::make('no_meja')
                    ->label('Meja')
                    ->getStateUsing(fn ($record) => $record->jenis_pemesanan === 'take_away'
                        ? 'Bawa pulang'
                        : ($record->no_meja ?? '-'))
                    ->description(fn ($record) => $record->jenis_pemesanan === 'take_away' ? null : 'Dine in')
                    ->sortable(),

                TextColumn::make('nama_pemesan')
                    ->label('Pelanggan')
                    ->searchable(),

                TextColumn::make('details_summary')
                    ->label('Item Pesanan')
                    ->wrap()
                    ->getStateUsing(function ($record) {
                        if ($record->details && $record->details->count() > 0) {
                            return $record->details
                                ->map(fn ($d) => '• ' . $d->nama_menu . ' ×' . $d->qty)
                                ->implode("\n");
                        }
                        return '-';
                    })
                    ->html()
                    ->formatStateUsing(fn ($state) => str(e($state))->replace("\n", '<br>'))
                    // Catatan pelanggan (mis. "less sugar") tampil tepat di bawah item
                    ->description(function ($record) {
                        $catatan = trim(preg_replace('/^\[[A-Z]+\]\s*/', '', (string) $record->catatan));

                        return $catatan !== '' ? 'Catatan: ' . str($catatan)->limit(60) : null;
                    }),

                // Total + status bayar dalam satu kolom agar tabel muat di layar laptop
                TextColumn::make('total_harga')
                    ->label('Total')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format((float) $state, 0, ',', '.'))
                    ->weight('bold')
                    ->color(fn ($record) => match ($record->status) {
                        'lunas' => 'success',
                        'batal' => 'danger',
                        default => 'warning',
                    })
                    ->description(fn ($record) => match ($record->status) {
                        'lunas'       => 'Lunas · ' . match ($record->payment_type) {
                            'cash' => 'Tunai', 'qris' => 'QRIS', null, '' => '-', default => 'Kartu/online',
                        },
                        'belum_lunas' => 'Belum dibayar',
                        'batal'       => 'Batal',
                        default       => $record->status,
                    })
                    ->alignEnd()
                    ->sortable(),

                // Status pembayaran (versi badge) tetap bisa ditampilkan dari menu kolom
                TextColumn::make('status')
                    ->label('Pembayaran')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->badge()
                    ->icon(fn ($state) => match ($state) {
                        'belum_lunas' => 'heroicon-o-clock',
                        'lunas'       => 'heroicon-o-banknotes',
                        'batal'       => 'heroicon-o-x-circle',
                        default       => 'heroicon-o-question-mark-circle',
                    })
                    ->color(fn ($state) => match ($state) {
                        'belum_lunas' => 'warning',
                        'lunas'       => 'success',
                        'batal'       => 'danger',
                        default       => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'belum_lunas' => 'Belum Lunas',
                        'lunas'       => 'Lunas',
                        'batal'       => 'Batal',
                        default       => $state,
                    }),

                // ✅ Status pesanan (field name status_pesanan dipertahankan, icon dari teman ditambahkan)
                TextColumn::make('status_pesanan')
                    ->label('Status Pesanan')
                    ->badge()
                    // Pesanan batal / belum dibayar belum dibuat barista, jadi jangan tampil "Sedang Dimasak"
                    ->icon(fn ($state, Pemesanan $record) => static::tampilanProses($state, $record)[2])
                    ->color(fn ($state, Pemesanan $record) => static::tampilanProses($state, $record)[1])
                    ->formatStateUsing(fn ($state, Pemesanan $record) => static::tampilanProses($state, $record)[0]),

                TextColumn::make('catatan')
                    ->label('Catatan')
                    ->limit(40)
                    ->color('gray')
                    ->size('sm')
                    ->wrap()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('sumber')
                    ->label('Sumber')
                    ->badge()
                    ->icon(fn ($state) => $state === 'customer' ? 'heroicon-o-device-phone-mobile' : 'heroicon-o-computer-desktop')
                    ->color(fn ($state) => $state === 'customer' ? 'info' : 'gray')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Waktu')
                    ->since()
                    ->color('gray')
                    ->size('sm')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->recordClasses(fn ($record) => match ($record->status) {
                'lunas'       => 'border-l-4 border-success-500',
                'batal'       => 'border-l-4 border-danger-500',
                default       => 'border-l-4 border-warning-500',
            })
            ->headerActions([
                Tables\Actions\Action::make('kasir')
                    ->label('Buka Kasir')
                    ->icon('heroicon-o-calculator')
                    ->color('primary')
                    ->url(url('/kasir')),

                Tables\Actions\CreateAction::make()
                    ->label('Pemesanan Baru')
                    ->icon('heroicon-o-plus-circle'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status Pembayaran')
                    ->options([
                        'belum_lunas' => 'Belum Lunas',
                        'lunas'       => 'Lunas',
                        'batal'       => 'Batal',
                    ]),

                Tables\Filters\SelectFilter::make('status_pesanan')
                    ->label('Status Pesanan')
                    ->options([
                        'diproses'   => 'Sedang Dimasak',
                        'diantarkan' => 'Sudah Diantarkan',
                        'selesai'    => 'Selesai',
                    ]),

                // ✅ Tambahan dari teman: filter jenis pemesanan
                Tables\Filters\SelectFilter::make('jenis_pemesanan')
                    ->label('Jenis Pemesanan')
                    ->options([
                        'dine_in'   => 'Dine In',
                        'take_away' => 'Take Away',
                    ]),

                Tables\Filters\SelectFilter::make('sumber')
                    ->label('Sumber')
                    ->options([
                        'kasir'    => 'Kasir',
                        'customer' => 'Customer',
                    ]),
            ])
            ->actions([
                // Satu tombol "langkah berikutnya": Lunas → Antar → Selesai
                Tables\Actions\Action::make('lunas_cash')
                    ->label('Lunas')
                    ->icon('heroicon-o-banknotes')
                    ->color('warning')
                    ->button()
                    ->size('sm')
                    ->visible(fn ($record) => $record->status === 'belum_lunas')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi pembayaran tunai')
                    ->modalDescription('Pastikan uang tunai sudah diterima sebelum mengonfirmasi.')
                    ->modalSubmitActionLabel('Ya, sudah dibayar')
                    ->action(function (Pemesanan $record) {
                        $record->tandaiLunas(['payment_type' => $record->payment_type ?: 'cash']);

                        \Filament\Notifications\Notification::make()
                            ->title('Pesanan ' . $record->kode_pemesanan . ' lunas')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('lanjut')
                    ->label(fn ($record) => $record->status_pesanan === 'diantarkan' ? 'Selesai' : 'Antar')
                    ->icon(fn ($record) => $record->status_pesanan === 'diantarkan' ? 'heroicon-o-check-circle' : 'heroicon-o-truck')
                    ->color(fn ($record) => $record->status_pesanan === 'diantarkan' ? 'success' : 'info')
                    ->button()
                    ->size('sm')
                    ->visible(fn ($record) => $record->status === 'lunas'
                        && in_array($record->status_pesanan, ['diproses', 'diantarkan'], true))
                    ->requiresConfirmation()
                    ->modalHeading(fn ($record) => $record->status_pesanan === 'diantarkan'
                        ? 'Selesaikan pesanan ini?'
                        : 'Pesanan sudah diantar ke pelanggan?')
                    ->modalSubmitActionLabel(fn ($record) => $record->status_pesanan === 'diantarkan' ? 'Ya, selesai' : 'Ya, sudah diantar')
                    ->action(function (Pemesanan $record) {
                        $record->lanjutkanStatus();

                        \Filament\Notifications\Notification::make()
                            ->title($record->status_pesanan === 'selesai' ? 'Pesanan selesai' : 'Pesanan diantarkan')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ])->tooltip('Lainnya'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPemesanans::route('/'),
            'create' => Pages\CreatePemesanan::route('/create'),
            'edit'   => Pages\EditPemesanan::route('/{record}/edit'),
        ];
    }
}