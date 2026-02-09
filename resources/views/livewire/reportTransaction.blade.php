<!DOCTYPE html>
<html lang="id">
<head>
    <title>Laporan Transaksi</title>
    <style>
        /* CSS Sederhana untuk Cetak */
        body { font-family: sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-right { text-align: right; }
        .total-row { font-weight: bold; background-color: #e2e8f0; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>Laporan Riwayat Transaksi</h2>
        <p>Periode: {{ \Carbon\Carbon::parse($start)->format('d M Y') }} s/d {{ \Carbon\Carbon::parse($end)->format('d M Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>ID Trx</th>
                <th>Customer</th>
                <th>Status</th>
                <th class="text-right">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $trx)
            <tr>
                <td>{{ $trx->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $trx->trx_id ?? $trx->id }}</td>
                <td>{{ $trx->user->name ?? '-' }}</td>
                <td>{{ $trx->created_at ? 'Success' : 'Pending' }}</td>
                <td class="text-right">Rp {{ number_format($trx->total_amount, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            {{-- BARIS TOTAL --}}
            <tr class="total-row">
                <td colspan="4" class="text-right">TOTAL KESELURUHAN</td>
                <td class="text-right">Rp {{ number_format($totalNominal, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <script>
        window.print(); // Otomatis buka dialog print saat halaman dimuat
    </script>
</body>
</html>