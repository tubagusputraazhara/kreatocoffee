<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pembelian Bahan Baku</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        th {
            background-color: #2B1D15;
            color: white;
            padding: 8px;
            text-align: left;
        }

        td {
            padding: 7px 8px;
            border-bottom: 1px solid #E9DFD5;
        }

        tr:nth-child(even) {
            background-color: #FBF7F2;
        }

        .footer {
            margin-top: 20px;
            font-size: 11px;
            color: #76665C;
            text-align: right;
        }
    </style>
</head>

<body>

    <h2>Data Pembelian Bahan Baku</h2>

    <table>
        <thead>
            <tr>
                <th>No Faktur</th>
                <th>Tanggal</th>
                <th>Nama Bahan</th>
                <th>Qty</th>
                <th>Harga Satuan</th>
                <th>Total Harga</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($pembelianBahanBakus as $pembelian)
            <tr>
                <td>{{ $pembelian->no_faktur }}</td>

                <td>
                    {{ \Carbon\Carbon::parse($pembelian->tgl)->format('d-m-Y H:i') }}
                </td>

                <td>
                    {{ $pembelian->bahanBaku->nama_bahan ?? '-' }}
                </td>

                <td>{{ $pembelian->jumlah }}</td>

                <td>
                    Rp {{ number_format($pembelian->harga_satuan, 0, ',', '.') }}
                </td>

                <td>
                    Rp {{ number_format($pembelian->total_harga, 0, ',', '.') }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d-m-Y H:i:s') }}
    </div>

</body>
</html>

