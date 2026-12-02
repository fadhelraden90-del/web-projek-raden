@php
    $companyName = \App\Models\Setting::companyName();
    $companyAddress = \App\Models\Setting::get('company_address');
    $companyPhone = \App\Models\Setting::get('company_phone');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $label }}</title>
    <style>
        @page { margin: 22px 26px; }
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 9px;
            color: #1f2937;
        }
        h1 { font-size: 14px; margin: 0 0 2px; }
        .muted { color: #64748b; font-size: 8px; }
        .header { border-bottom: 1.5px solid #4f46e5; padding-bottom: 6px; margin-bottom: 10px; }
        .title { font-size: 11px; font-weight: bold; margin: 8px 0 1px; }
        .period { margin: 0 0 8px; color: #475569; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 0.5px solid #94a3b8; padding: 3px 4px; text-align: left; vertical-align: top; }
        th { background-color: #eef2ff; font-size: 7.5px; text-transform: uppercase; }
        .center { text-align: center; }
        tfoot td { font-weight: bold; background-color: #f1f5f9; }
        .summary { margin-top: 8px; font-size: 9px; }
        .footer { position: fixed; bottom: -8px; left: 0; right: 0; font-size: 7px; color: #94a3b8; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $companyName }}</h1>
        <div class="muted">
            {{ $companyAddress ?: '-' }}@if ($companyPhone) &middot; {{ $companyPhone }} @endif
        </div>
    </div>

    <div class="title">{{ $periodLabel }}</div>
    <div class="period">{{ $start->isoFormat('D MMMM Y') }} s/d {{ $end->isoFormat('D MMMM Y') }}</div>

    <table>
        <thead>
            <tr>
                <th class="center">No</th>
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
                <td colspan="7">Total kunjungan: {{ $summary['total'] }} &middot; Total pengunjung: {{ $summary['visitors'] }}</td>
                <td class="center">{{ $summary['visitors'] }}</td>
                <td colspan="3"></td>
            </tr>
        </tfoot>
    </table>

    <div class="summary">
        Selesai: {{ $summary['completed'] }} &middot; Masih berkunjung: {{ $summary['visiting'] }}
    </div>

    <div class="footer">Dicetak {{ now()->isoFormat('D MMMM Y HH:mm') }} &middot; Sistem Buku Tamu</div>
</body>
</html>
