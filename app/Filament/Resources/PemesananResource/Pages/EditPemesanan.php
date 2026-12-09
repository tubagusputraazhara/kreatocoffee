<?php

namespace App\Filament\Resources\PemesananResource\Pages;

use App\Filament\Resources\PemesananResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPemesanan extends EditRecord
{
    protected static string $resource = PemesananResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (($data['jenis_pemesanan'] ?? 'dine_in') === 'take_away') {
            $data['no_meja'] = null;
        }

        return $data;
    }

    protected function afterSave(): void
    {
        $this->record->hitungUlangTotal();

        if ($this->record->status === 'lunas') {
            $this->record->tandaiLunas();
        }
    }
}
