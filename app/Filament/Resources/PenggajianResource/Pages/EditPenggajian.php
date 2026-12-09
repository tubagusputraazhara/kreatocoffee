<?php

namespace App\Filament\Resources\PenggajianResource\Pages;

use App\Filament\Concerns\BuatJurnalOtomatis;
use App\Filament\Resources\PenggajianResource;
use App\Services\JurnalService;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPenggajian extends EditRecord
{
    use BuatJurnalOtomatis;

    protected static string $resource = PenggajianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    /**
     * Saat status diubah menjadi Dibayar → buat jurnal (sekali saja).
     */
    protected function afterSave(): void
    {
        if ($this->record->status === 'Dibayar') {
            $this->buatJurnalSekali($this->record->id_penggajian, fn () => JurnalService::jurnalPenggajian($this->record));
        }
    }
}
