<?php

namespace App\Filament\Resources\PenggajianResource\Pages;

use App\Filament\Concerns\BuatJurnalOtomatis;
use App\Filament\Resources\PenggajianResource;
use App\Services\JurnalService;
use Filament\Resources\Pages\CreateRecord;

class CreatePenggajian extends CreateRecord
{
    use BuatJurnalOtomatis;

    protected static string $resource = PenggajianResource::class;

    /**
     * Jurnal penggajian hanya dibuat jika status = Dibayar
     * (gaji yang masih Pending belum mengurangi kas).
     */
    protected function afterCreate(): void
    {
        if ($this->record->status === 'Dibayar') {
            $this->buatJurnalSekali($this->record->id_penggajian, fn () => JurnalService::jurnalPenggajian($this->record));
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
