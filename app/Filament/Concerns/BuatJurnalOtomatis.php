<?php

namespace App\Filament\Concerns;

use App\Models\JurnalUmum;
use Filament\Notifications\Notification;

/**
 * Helper untuk halaman Create/Edit Filament yang membuat jurnal otomatis.
 * - Tidak membuat jurnal ganda (cek berdasarkan kolom `ref`)
 * - Jika gagal (mis. COA belum di-seed) data tetap tersimpan & admin diberi peringatan
 */
trait BuatJurnalOtomatis
{
    protected function buatJurnalSekali(string $ref, callable $pembuat): void
    {
        if (JurnalUmum::where('ref', $ref)->exists()) {
            return;
        }

        try {
            $pembuat();
        } catch (\Throwable $e) {
            report($e);

            Notification::make()
                ->title('Data tersimpan, tetapi jurnal gagal dibuat')
                ->body($e->getMessage())
                ->warning()
                ->persistent()
                ->send();
        }
    }
}
