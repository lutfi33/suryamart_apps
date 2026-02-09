<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Absensi</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }

        .print-container {
            max-width: 1000px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #1e293b;
            padding-bottom: 20px;
        }

        .header h1 {
            font-size: 24px;
            color: #1e293b;
            margin-bottom: 5px;
        }

        .header p {
            color: #64748b;
            font-size: 14px;
        }

        .period-info {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 30px;
            font-size: 14px;
            color: #64748b;
        }

        .period-info span {
            display: flex;
            gap: 8px;
        }

        .period-info strong {
            color: #1e293b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }

        thead {
            background-color: #0f172a;
            color: white;
        }

        th {
            padding: 12px;
            text-align: left;
            font-weight: 600;
            border: 1px solid #cbd5e1;
        }

        td {
            padding: 12px;
            border: 1px solid #e2e8f0;
        }

        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        tbody tr:hover {
            background-color: #f1f5f9;
        }

        .text-center {
            text-align: center;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-hadir {
            background-color: #dcfce7;
            color: #166534;
        }

        .status-izin {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .status-sakit {
            background-color: #fed7aa;
            color: #b45309;
        }

        .status-berangkat {
            background-color: #e0e7ff;
            color: #4c1d95;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            font-size: 12px;
            color: #64748b;
        }

        .print-info {
            text-align: center;
            margin: 20px 0;
            padding: 15px;
            background-color: #f0f9ff;
            border-left: 4px solid #0284c7;
            font-size: 13px;
            color: #0c4a6e;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .print-container {
                box-shadow: none;
                padding: 20px;
            }

            .print-info {
                display: none;
            }

            .print-button {
                display: none;
            }

            @page {
                margin: 20mm;
            }
        }

        .print-button {
            display: flex;
            justify-content: center;
            margin: 20px 0;
        }

        .print-button button {
            background-color: #1e293b;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: background-color 0.3s;
        }

        .print-button button:hover {
            background-color: #0f172a;
        }

        .no-data {
            text-align: center;
            padding: 40px;
            color: #94a3b8;
        }
    </style>
</head>
<body>
    <div class="print-container">
        <div class="header">
            <h1>📋 Laporan Absensi</h1>
            <p>Rekap Data Kehadiran Karyawan</p>
        </div>

        <div class="period-info">
            <span>Periode: <strong>{{ \Carbon\Carbon::parse($dateStart)->translatedFormat('d F Y') }} - {{ \Carbon\Carbon::parse($dateEnd)->translatedFormat('d F Y') }}</strong></span>
            <span>Total: <strong>{{ $attendances->count() }} Catatan</strong></span>
        </div>

        @if($attendances->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th style="width: 5%">#</th>
                        <th style="width: 20%">Nama Karyawan</th>
                        <th style="width: 15%">Tanggal</th>
                        <th style="width: 12%" class="text-center">Jam Masuk</th>
                        <th style="width: 12%" class="text-center">Jam Keluar</th>
                        <th style="width: 12%" class="text-center">Durasi</th>
                        <th style="width: 14%" class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($attendances as $index => $item)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td>{{ $item->Employee->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->date)->translatedFormat('d F Y') }}</td>
                            <td class="text-center">{{ \Carbon\Carbon::parse($item->check_in)->format('H:i') }}</td>
                            <td class="text-center">
                                @if($item->check_out)
                                    {{ \Carbon\Carbon::parse($item->check_out)->format('H:i') }}
                                @else
                                    <span style="color: #94a3b8;">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($item->check_out)
                                    {{ \Carbon\Carbon::parse($item->check_in)->diff(\Carbon\Carbon::parse($item->check_out))->format('%Hh %Im') }}
                                @else
                                    <span style="color: #94a3b8;">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <span class="status-badge status-{{ strtolower(str_replace(' ', '-', $item->status)) }}">
                                    {{ $item->status ?? 'Alpha' }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="no-data">
                <p>📭 Tidak ada data absensi untuk periode yang dipilih</p>
            </div>
        @endif

        <div class="footer">
            <p>Dicetak pada: {{ now()->translatedFormat('d F Y H:i') }}</p>
        </div>
    </div>

    <div class="print-button">
        <button onclick="window.print()">🖨️ Cetak Dokumen</button>
    </div>

    <script>
        // Auto-print on page load (optional - uncomment jika ingin auto-print)
        // window.onload = () => {
        //     window.print();
        // };
    </script>
</body>
</html>
