{{-- Struk pelanggan (PDF, kertas 80 mm). Dibuat oleh App\Services\StrukPesanan. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk {{ $p->kode_pemesanan }} · Kreato Coffee</title>
    <style>
        @page { margin: 14pt 13pt; }
        * { margin: 0; padding: 0; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 8.4pt; line-height: 1.4; color: #2B1D15; }

        .kepala { text-align: center; }
        .kepala img { width: 34pt; height: 34pt; }
        .merek { font-size: 12.5pt; font-weight: bold; margin-top: 3pt; }
        .sub { font-size: 7.4pt; color: #76665C; }

        .garis { border-top: 1pt dashed #B9A89A; margin: 8pt 0; }

        table { width: 100%; border-collapse: collapse; }
        td { vertical-align: top; padding: 1.2pt 0; }
        .label { color: #76665C; width: 46pt; }
        .kanan { text-align: right; white-space: nowrap; }

        .item-nama { font-weight: bold; padding-top: 3pt; }
        .item-rinci td { color: #5A4A40; padding-top: 0; }

        .total td { font-size: 10.5pt; font-weight: bold; padding-top: 2pt; }

        .status { display: inline-block; padding: 1.5pt 6pt; border-radius: 6pt; font-weight: bold; font-size: 7.8pt; }
        .status-lunas { background: #E3EEDD; color: #3B6332; }
        .status-tunggu { background: #F8E6C9; color: #7A4F12; }
        .status-batal { background: #F6DAD5; color: #9C2F20; }

        .catatan { background: #F6F0E9; padding: 5pt 6pt; margin-top: 6pt; font-size: 7.8pt; }
        .kaki { text-align: center; font-size: 7.6pt; color: #76665C; }
        .kaki b { color: #2B1D15; font-size: 8.4pt; }
    </style>
</head>
<body>
<div id="struk">
    <div class="kepala">
        <img src="{{ $logo }}" alt="">
        <div class="merek">Kreato Coffee</div>
        <div class="sub">Coffee &amp; Eatery</div>
    </div>

    <div class="garis"></div>

    <table>
        <tr><td class="label">Kode</td><td class="kanan"><b>{{ $p->kode_pemesanan }}</b></td></tr>
        <tr><td class="label">Waktu</td><td class="kanan">{{ $p->created_at->translatedFormat('j M Y, H.i') }}</td></tr>
        <tr><td class="label">Nama</td><td class="kanan">{{ $p->nama_pemesan }}</td></tr>
        <tr>
            <td class="label">{{ $p->no_meja ? 'Meja' : 'Jenis' }}</td>
            <td class="kanan">{{ $p->no_meja ? trim(str_replace('Meja', '', $p->no_meja)) : 'Bawa pulang' }}</td>
        </tr>
    </table>

    <div class="garis"></div>

    <table>
        @foreach ($p->details as $item)
            <tr><td class="item-nama" colspan="2">{{ $item->nama_menu }}</td></tr>
            <tr class="item-rinci">
                <td>{{ $item->qty }} × Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                <td class="kanan">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>

    <div class="garis"></div>

    <table>
        <tr class="total"><td>Total</td><td class="kanan">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td></tr>
        <tr><td class="label">Pembayaran</td><td class="kanan">{{ $caraBayar }}</td></tr>
        <tr>
            <td class="label">Status</td>
            <td class="kanan">
                <span class="status {{ match ($p->status) { 'lunas' => 'status-lunas', 'batal' => 'status-batal', default => 'status-tunggu' } }}">{{ $status }}</span>
            </td>
        </tr>
    </table>

    @if ($p->catatan)
        <div class="catatan"><b>Catatan:</b> {{ $p->catatan }}</div>
    @endif

    <div class="garis"></div>

    <div class="kaki">
        <b>Terima kasih sudah mampir!</b><br>
        @if ($p->status === 'lunas')
            Simpan struk ini sebagai bukti pembayaran.
        @elseif ($p->status === 'batal')
            Pesanan ini tidak diproses.
        @elseif ($p->snap_token)
            Pesanan diproses setelah pembayaran online diterima.
        @else
            Tunjukkan kode pesanan ini ke kasir saat membayar.
        @endif
    </div>
</div>
</body>
</html>
