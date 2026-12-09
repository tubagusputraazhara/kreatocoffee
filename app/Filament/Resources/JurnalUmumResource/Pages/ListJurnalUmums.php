<?php

namespace App\Filament\Resources\JurnalUmumResource\Pages;

use App\Filament\Exports\JurnalUmumExporter;
use App\Filament\Resources\JurnalUmumResource;
use App\Filament\Widgets\DetailJurnalUmumWidget; // ✅ import widget
use Filament\Actions\ExportAction;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Resources\Pages\ListRecords;

class ListJurnalUmums extends ListRecords
{
    protected static string $resource = JurnalUmumResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Unduhan dikumpulkan dalam satu tombol "Ekspor"
            ActionGroup::make([
                ExportAction::make()
                    ->label('Excel / CSV')
                    ->icon('heroicon-o-table-cells')
                    ->exporter(JurnalUmumExporter::class),

                Action::make('export_pdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->url(route('jurnal.export.pdf'))
                    ->openUrlInNewTab(),
            ])
            ->label('Ekspor')
            ->icon('heroicon-m-arrow-down-tray')
            ->color('gray')
            ->button(),
        ];
    }

        protected function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Widgets\DetailJurnalUmumWidget::class,
        ];
    }
}