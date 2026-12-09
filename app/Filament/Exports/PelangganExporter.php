<?php

namespace App\Filament\Exports;

use App\Models\Pelanggan;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class PelangganExporter extends Exporter
{
    protected static ?string $model = Pelanggan::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID Pelanggan'),
            ExportColumn::make('nama_pelanggan')->label('Nama Pelanggan'),
            ExportColumn::make('no_hp')->label('No. HP'),
            ExportColumn::make('created_at')->label('Tanggal Bergabung'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Export pelanggan selesai. ' . number_format($export->successful_rows) . ' baris berhasil diekspor.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . number_format($failedRowsCount) . ' baris gagal diekspor.';
        }

        return $body;
    }
}
//