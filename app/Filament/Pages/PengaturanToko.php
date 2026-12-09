<?php

namespace App\Filament\Pages;

use App\Models\Pengaturan;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

/**
 * Diatur admin (pemilik / staf IT). Perubahan langsung berlaku di
 * halaman kasir (/kasir) dan halaman order pelanggan (/order).
 */
class PengaturanToko extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    protected static ?string $navigationGroup = 'Pengaturan';
    protected static ?string $navigationLabel = 'Pengaturan Toko';
    protected static ?string $title = 'Pengaturan Toko';
    protected static ?int $navigationSort = 1;
    protected static ?string $slug = 'pengaturan-toko';

    protected static string $view = 'filament.pages.pengaturan-toko';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public function mount(): void
    {
        $this->form->fill(Pengaturan::semua());
    }

    public function form(Form $form): Form
    {
        return $form
            ->statePath('data')
            ->schema([
                Section::make('Meja')
                    ->description('Daftar meja yang bisa dipilih di kasir dan di halaman order pelanggan.')
                    ->schema([
                        TextInput::make('jumlah_meja')
                            ->label('Jumlah meja')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(200)
                            ->required()
                            ->suffix('meja'),
                    ]),

                Section::make('Kasir')
                    ->description('Metode pembayaran yang muncul di layar kasir.')
                    ->schema([
                        CheckboxList::make('metode_kasir')
                            ->label('Metode pembayaran aktif')
                            ->options(Pengaturan::METODE_KASIR)
                            ->descriptions([
                                'qris'  => 'Butuh key Midtrans yang valid.',
                                'debit' => 'Lewat popup Midtrans (kartu debit/kredit).',
                            ])
                            ->required()
                            ->minItems(1)
                            ->columns(3),
                    ]),

                Section::make('Order pelanggan dari meja')
                    ->description('Halaman /order yang dibuka pelanggan dari QR di meja.')
                    ->schema([
                        Toggle::make('order_online_buka')
                            ->label('Terima pesanan dari meja')
                            ->helperText('Matikan saat toko tutup atau dapur penuh.')
                            ->live(),
                        CheckboxList::make('metode_order')
                            ->label('Cara bayar untuk pelanggan')
                            ->options(Pengaturan::METODE_ORDER)
                            ->descriptions([
                                'online' => 'Lewat Midtrans. Butuh key Midtrans yang valid.',
                                'kasir'  => 'Pesanan masuk ke kasir dengan status menunggu pembayaran.',
                            ])
                            ->required()
                            ->minItems(1)
                            ->columns(2)
                            ->visible(fn (Get $get) => (bool) $get('order_online_buka')),
                        Textarea::make('pesan_order_tutup')
                            ->label('Pesan saat pemesanan ditutup')
                            ->rows(2)
                            ->maxLength(200)
                            ->visible(fn (Get $get) => ! $get('order_online_buka')),
                    ]),
            ]);
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('simpan')
                ->label('Simpan pengaturan')
                ->submit('simpan'),
        ];
    }

    public function simpan(): void
    {
        $data = $this->form->getState();

        Pengaturan::simpan([
            'jumlah_meja'       => (int) $data['jumlah_meja'],
            'metode_kasir'      => array_values($data['metode_kasir'] ?? ['cash']),
            'order_online_buka' => (bool) ($data['order_online_buka'] ?? false),
            'metode_order'      => array_values($data['metode_order'] ?? Pengaturan::metodeOrderPelanggan()),
            'pesan_order_tutup' => $data['pesan_order_tutup'] ?? Pengaturan::bawaan()['pesan_order_tutup'],
        ]);

        Notification::make()
            ->title('Pengaturan disimpan')
            ->body('Kasir dan halaman order pelanggan langsung memakai pengaturan baru.')
            ->success()
            ->send();
    }
}
