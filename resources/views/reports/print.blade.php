@php
    $companyName = \App\Models\Setting::companyName();
    $companyAddress = \App\Models\Setting::get('company_address');
    $companyPhone = \App\Models\Setting::get('company_phone');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $label }} · {{ $companyName }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            color: #1f2937;
            margin: 0;
            padding: 24px;
            font-size: 12px;
        }
        .toolbar {
            display: flex;
            justify-content: flex-end;
            gap: 8px;
            margin-bottom: 16px;
        }
        .toolbar button {
            font: inherit;
            padding: 8px 16px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #fff;
            cursor: pointer;
        }
        .toolbar button.primary {
            background: #4f46e5;
            border-color: #4f46e5;
            color: #fff;
        }
        header { border-bottom: 2px solid #4f46e5; padding-bottom: 12px; margin-bottom: 16px; }
        header h1 { margin: 0 0 4px; font-size: 18px; }
        header .muted { color: #64748b; font-size: 11px; }
        .report-title { margin: 16px 0 4px; font-size: 14px; font-weight: 700; }
        .report-period { margin: 0 0 14px; color: #475569; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background: #eef2ff; font-size: 10px; text-transform: uppercase; letter-spacing: .04em; }
        td.center { text-align: center; }
        tfoot td { font-weight: 700; background: #f8fafc; }
        .signature { display: flex; justify-content: flex-end; margin-top: 40px; }
        .signature div { text-align: center; width: 240px; }
        .signature .space { height: 64px; }
        @media print {
            body { padding: 0; }
            .toolbar { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="toolbar">
        <button type="button" onclick="window.print()">Cetak</button>
        <button type="button" class="primary" onclick="window.close()">Tutup</button>
    </div>

    <header>
        <h1>{{ $companyName }}</h1>
        <div class="muted">
            {{ $companyAddress ?: '-' }}@if ($companyPhone) · {{ $companyPhone }} @endif
        </div>
    </header>

    <div class="report-title">{{ $periodLabel }}</div>
    <p class="report-period">{{ $start->isoFormat('D MMMM Y') }} s/d {{ $end->isoFormat('D MMMM Y') }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama Tamu</th>
                <th>Instansi</th>
                <th>Telepon</th>
                <th>Dituju</th>
                <th>Keperluan</th>
                <th class="center">Jumlah</th>
                <th>Masuk</th>
                <th>Pulang</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($visits as $index => $visit)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $visit->visit_date->format('d/m/Y') }}</td>
                    <td>{{ $visit->guest->name }}</td>
                    <td>{{ $visit->guest->institution?->name ?? '-' }}</td>
                    <td>{{ $visit->guest->phone ?? '-' }}</td>
                    <td>{{ $visit->recipient_name ?: ($visit->employee?->name ?? '-') }}</td>
                    <td>{{ $visit->purpose }}</td>
                    <td class="center">{{ $visit->visitor_count }}</td>
                    <td>{{ $visit->checkInLabel() }}</td>
                    <td>{{ $visit->checkOutLabel() }}</td>
                    <td>{{ $visit->statusLabel() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="center">Tidak ada kunjungan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7">Total kunjungan: {{ $summary['total'] }}</td>
                <td class="center">{{ $summary['visitors'] }}</td>
                <td colspan="3"></td>
            </tr>
        </tfoot>
    </table>

    <div class="signature">
        <div>
            <div>Bandung, {{ now()->isoFormat('D MMMM Y') }}</div>
            <div>Petugas Buku Tamu</div>
            <div class="space"></div>
            <div>(...................................)</div>
        </div>
    </div>
</body>
</html>
