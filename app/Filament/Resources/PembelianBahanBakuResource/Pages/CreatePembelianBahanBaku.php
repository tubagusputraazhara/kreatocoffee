<?php

namespace App\Filament\Resources\PembelianBahanBakuResource\Pages;

use App\Filament\Concerns\BuatJurnalOtomatis;
use App\Filament\Resources\PembelianBahanBakuResource;
use App\Services\JurnalService;
use Filament\Resources\Pages\CreateRecord;

class CreatePembelianBahanBaku extends CreateRecord
{
    use BuatJurnalOtomatis;

    protected static string $resource = PembelianBahanBakuResource::class;

    protected function afterCreate(): void
    {
        $this->buatJurnalSekali($this->record->no_faktur, fn () => JurnalService::jurnalPembelian($this->record));
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
