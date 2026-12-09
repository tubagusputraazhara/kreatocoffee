<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pemesanan — Kreato Coffee</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #2B1D15;
            background: #fff;
        }

        .letterhead {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 20px 24px 16px;
            border-bottom: 3px solid #C8412E;
            margin-bottom: 20px;
        }

        .brand-name {
            font-size: 22px;
            font-weight: bold;
            color: #C8412E;
            letter-spacing: 1px;
        }

        .brand-sub {
            font-size: 10px;
            color: #76665C;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .doc-info {
            text-align: right;
        }

        .doc-title {
            font-size: 14px;
            font-weight: bold;
            color: #2B1D15;
        }

        .doc-date {
            font-size: 10px;
            color: #76665C;
            margin-top: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 0 0 24px;
        }

        thead th {
            background-color: #2B1D15;
            color: #fff;
            padding: 8px 10px;
            text-align: left;
            font-size: 11px;
        }

        tbody td {
            padding: 7px 10px;
            border-bottom: 1px solid #F3EBE2;
            vertical-align: top;
        }

        tbody tr:nth-child(even) {
            background-color: #FBF7F2;
        }

        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: bold;
        }

        .badge-pending  { background: #FCEFD9; color: #8A5410; }
        .badge-selesai  { background: #EAF2E3; color: #3F6B34; }
        .badge-lunas    { background: #EAF2E3; color: #3F6B34; }
        .badge-belum_lunas { background: #FCEFD9; color: #8A5410; }
        .badge-batal    { background: #FDECE7; color: #9E2F1E; }
        .badge-customer { background: #F3EBE2; color: #6B4C3B; }
        .badge-kasir    { background: #E9DFD5; color: #4A3D35; }

        .text-right { text-align: right; }
        .text-center { text-align: center; }

        .summary-box {
            background: #FBF7F2;
            border: 1px solid #E9DFD5;
            border-radius: 8px;
            padding: 12px 16px;
            width: 240px;
            float: right;
            margin-bottom: 40px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
            border-bottom: 1px solid #E9DFD5;
        }

        .summary-row:last-child {
            border-bottom: none;
            font-weight: bold;
            font-size: 12px;
            padding-top: 8px;
        }

        .summary-label { color: #76665C; }
        .summary-val   { color: #2B1D15; font-weight: 500; }
        .summary-total { color: #C8412E; }

        /* TTD Section */
        .ttd-section {
            clear: both;
            margin-top: 20px;
            display: table;
            width: 100%;
        }

        .ttd-box {
            display: table-cell;
            width: 33%;
            text-align: center;
            padding: 0 12px;
        }

        .ttd-title {
            font-size: 11px;
            color: #6B4C3B;
            margin-bottom: 60px;
        }

        .ttd-line {
            border-top: 1px solid #2B1D15;
            padding-top: 6px;
        }

        .ttd-name {
            font-size: 11px;
            font-weight: bold;
            color: #2B1D15;
        }

        .ttd-jabatan {
            font-size: 10px;
            color: #76665C;
        }

        .footer {
            margin-top: 24px;
            text-align: center;
            font-size: 10px;
            color: #A8968A;
            border-top: 1px solid #E9DFD5;
            padding-top: 10px;
        }

        .clearfix::after {
            content: '';
            display: table;
            clear: both;
        }
    </style>
</head>
<body>

    {{-- Letterhead --}}
    <div class="letterhead">
        <div>
            <div class="brand-name">Kreato Coffee</div>
            <div class="brand-sub">Coffee &amp; Eatery</div>
        </div>
        <div class="doc-info">
            <div class="doc-title">Laporan Transaksi Pemesanan</div>
            <div class="doc-date">Dicetak pada: {{ now()->format('d/m/Y H:i') }}</div>
        </div>
    </div>

    {{-- Tabel --}}
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Pemesan</th>
                <th>Meja</th>
                <th>Sumber</th>
                <th>Menu Dipesan</th>
                <th>Status</th>
                <th class="text-right">Total</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach($pemesanans as $p)
                @php $grandTotal += $p->total_harga; @endphp
                <tr>
                    <td>{{ $p->kode_pemesanan }}</td>
                    <td>{{ $p->nama_pemesan }}</td>
                    <td>{{ $p->no_meja }}</td>
                    <td>
                        <span class="badge badge-{{ $p->sumber }}">
                            {{ ucfirst($p->sumber) }}
                        </span>
                    </td>
                    <td>
                        @foreach($p->details as $d)
                            {{ $d->nama_menu }} (x{{ $d->qty }})<br>
                        @endforeach
                    </td>
                    <td>
                        <span class="badge badge-{{ $p->status }}">
                            {{ ucfirst(str_replace('_', ' ', $p->status)) }}
                        </span>
                    </td>
                    <td class="text-right">
                        Rp {{ number_format($p->total_harga, 0, ',', '.') }}
                    </td>
                    <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Summary --}}
    <div class="clearfix">
        <div class="summary-box">
            <div class="summary-row">
                <span class="summary-label">Total Transaksi</span>
                <span class="summary-val">{{ $pemesanans->count() }} pesanan</span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Lunas</span>
                <span class="summary-val">
                    {{ $pemesanans->where('status', 'lunas')->count() }}
                </span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Belum lunas</span>
                <span class="summary-val">
                    {{ $pemesanans->where('status', 'belum_lunas')->count() }}
                </span>
            </div>
            <div class="summary-row">
                <span class="summary-label">Grand Total</span>
                <span class="summary-total">
                    Rp {{ number_format($grandTotal, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>

    {{-- TTD Section --}}
    <div class="ttd-section">
        <div class="ttd-box">
            <p class="ttd-title">Dibuat Oleh</p>
            <div class="ttd-line">
                <p class="ttd-name">( _________________ )</p>
                <p class="ttd-jabatan">Staff / Kasir</p>
            </div>
        </div>
        <div class="ttd-box">
            <p class="ttd-title">Diperiksa Oleh</p>
            <div class="ttd-line">
                <p class="ttd-name">( _________________ )</p>
                <p class="ttd-jabatan">Manajer Operasional</p>
            </div>
        </div>
        <div class="ttd-box">
            <p class="ttd-title">Disetujui Oleh</p>
            <div class="ttd-line">
                <p class="ttd-name">( _________________ )</p>
                <p class="ttd-jabatan">CEO Kreato Coffee</p>
            </div>
        </div>
    </div>

    <div class="footer">
        Kreato Coffee — Dokumen ini dicetak secara otomatis oleh sistem
    </div>

</body>
</html>