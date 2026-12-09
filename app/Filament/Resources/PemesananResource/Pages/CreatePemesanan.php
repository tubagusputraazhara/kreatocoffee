<?php

namespace App\Filament\Resources\PemesananResource\Pages;

use App\Filament\Resources\PemesananResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePemesanan extends CreateRecord
{
    protected static string $resource = PemesananResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['sumber'] = $data['sumber'] ?? 'kasir';

        if (($data['jenis_pemesanan'] ?? 'dine_in') === 'take_away') {
            $data['no_meja'] = null;
        }

        // status lunas diproses di afterCreate supaya jurnal ikut dibuat
        $data['jurnal_dibuat'] = false;

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->hitungUlangTotal();

        if ($this->record->status === 'lunas') {
            $this->record->tandaiLunas();
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
