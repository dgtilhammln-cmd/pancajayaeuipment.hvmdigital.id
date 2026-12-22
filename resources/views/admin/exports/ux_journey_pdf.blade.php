<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan UX &amp; Visitor Journey - {{ $company }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #0f172a;
            margin: 18px;
        }

        h1 {
            font-size: 16px;
            margin: 0 0 4px;
            color: #0f172a;
        }

        .sub {
            font-size: 10px;
            color: #64748b;
            margin-bottom: 14px;
        }

        .kpi-row {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .kpi-row td {
            width: 20%;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            padding: 8px 10px;
        }

        .kpi-lbl {
            font-size: 8px;
            color: #64748b;
            text-transform: uppercase;
        }

        .kpi-val {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
            margin-top: 2px;
        }

        table.list {
            width: 100%;
            border-collapse: collapse;
        }

        table.list th {
            background: #0f172a;
            color: #ffffff;
            text-align: left;
            padding: 6px 7px;
            font-size: 9px;
        }

        table.list td {
            border-bottom: 1px solid #e2e8f0;
            padding: 6px 7px;
            vertical-align: top;
            font-size: 9px;
        }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 8px;
            font-weight: bold;
            background: #eff6ff;
            color: #0084ff;
        }

        .badge-ok {
            background: #ecfdf5;
            color: #059669;
        }
    </style>
</head>

<body>
    <h1>Laporan User Experience &amp; Visitor Journey</h1>
    <div class="sub">{{ $company }} &bull; Periode {{ $days }} hari terakhir &bull; Filter Device:
        {{ strtoupper($device) }} &bull; Dicetak {{ now()->format('d/m/Y H:i') }} WIB</div>

    <table class="kpi-row">
        <tr>
            <td>
                <div class="kpi-lbl">Total Sesi Unik</div>
                <div class="kpi-val">{{ $summary['sessions_count'] }}</div>
            </td>
            <td>
                <div class="kpi-lbl">Mobile / Desktop</div>
                <div class="kpi-val">{{ $summary['mobile_pct'] }}% / {{ $summary['desktop_pct'] }}%</div>
            </td>
            <td>
                <div class="kpi-lbl">Rata-rata Durasi / Hal</div>
                <div class="kpi-val">{{ $summary['avg_duration'] }} dtk</div>
            </td>
            <td>
                <div class="kpi-lbl">Rata-rata Scroll</div>
                <div class="kpi-val">{{ $summary['avg_scroll'] }}%</div>
            </td>
            <td>
                <div class="kpi-lbl">Konversi WA / Form</div>
                <div class="kpi-val">{{ $summary['converted_cnt'] }} sesi</div>
            </td>
        </tr>
    </table>

    <table class="list">
        <thead>
            <tr>
                <th style="width:10%;">Waktu</th>
                <th style="width:13%;">Device / OS</th>
                <th style="width:12%;">Kota &amp; Sumber</th>
                <th style="width:45%;">Alur Halaman (Entry &rarr; Next &rarr; Exit)</th>
                <th style="width:10%;">Total Durasi</th>
                <th style="width:10%;">Max Scroll</th>
            </tr>
        </thead>
        <tbody>
            @forelse($summary['sessions'] as $s)
                <tr>
                    <td>
                        {{ $s['started_at'] }}<br>
                        <span style="color:#64748b;font-size:8px;">ID: #{{ $s['short_id'] ?? '-' }}</span>
                    </td>
                    <td>
                        <strong>{{ ucfirst($s['device_type']) }}</strong> ({{ $s['screen_res'] ?? '-' }})<br>
                        <span style="color:#64748b;">{{ $s['browser'] }} / {{ $s['os'] }} &bull;
                            IP:{{ $s['ip_hash'] ?? '-' }}</span>
                    </td>
                    <td>
                        {{ $s['city'] }}<br>
                        <span class="badge">{{ $s['source'] }}</span>
                        @if($s['converted'])
                            <span class="badge badge-ok">Converted</span>
                        @endif
                    </td>
                    <td>
                        @foreach($s['steps'] as $idx => $st)
                            @if($idx > 0) &rarr; @endif
                            <strong>{{ $st['path'] }}</strong> ({{ $st['sec'] }}s, {{ $st['scroll'] }}%)
                        @endforeach
                    </td>
                    <td><strong>{{ $s['total_sec'] }} dtk</strong><br><span style="color:#64748b;">{{ $s['steps_count'] }}
                            hal</span></td>
                    <td>{{ $s['max_scroll'] }}%</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;color:#64748b;padding:14px;">Belum ada data perjalanan
                        pengunjung pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>