<?php

namespace App\Filament\Resources\BiayaOperasionalResource\Pages;

use App\Filament\Concerns\BuatJurnalOtomatis;
use App\Filament\Resources\BiayaOperasionalResource;
use App\Services\JurnalService;
use Filament\Resources\Pages\CreateRecord;

class CreateBiayaOperasional extends CreateRecord
{
    use BuatJurnalOtomatis;

    protected static string $resource = BiayaOperasionalResource::class;

    protected function afterCreate(): void
    {
        $this->buatJurnalSekali('BOP-' . $this->record->id_biaya, fn () => JurnalService::jurnalOperasional($this->record));
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
