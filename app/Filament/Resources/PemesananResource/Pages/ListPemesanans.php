<?php

namespace App\Filament\Resources\PemesananResource\Pages;

use App\Filament\Resources\PemesananResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\ExportAction;
use App\Filament\Exports\PemesananExporter;
use App\Models\Pemesanan;
use Barryvdh\DomPDF\Facade\Pdf;

class ListPemesanans extends ListRecords
{
    protected static string $resource = PemesananResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Unduhan dikumpulkan dalam satu tombol "Ekspor"
            ActionGroup::make([
                ExportAction::make()
                    ->label('Excel / CSV')
                    ->icon('heroicon-o-table-cells')
                    ->exporter(PemesananExporter::class),

                Action::make('downloadPdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->action(function () {
                        $pemesanans = Pemesanan::with('details') // ← tambah with details
                            ->orderBy('created_at', 'desc')
                            ->get();

                        $pdf = Pdf::loadView('pdf.pemesanan', ['pemesanans' => $pemesanans])
                            ->setPaper('a4', 'landscape'); // ← landscape biar lega

                        return response()->streamDownload(
                            fn () => print($pdf->output()),
                            'Laporan-Pemesanan-' . now()->format('Y-m-d') . '.pdf'
                        );
                    }),
            ])
                ->label('Ekspor')
                ->icon('heroicon-m-arrow-down-tray')
                ->color('gray')
                ->button(),
        ];
    }
}