{{-- Dedicated PDF view — inline CSS only, no CDN --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Attendance Report</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            background: #ffffff;
            line-height: 1.5;
        }

        /* ── Cover / Header ── */
        .cover {
            background: #1e293b;
            color: #ffffff;
            padding: 32px 36px 28px;
            margin-bottom: 0;
        }
        .cover-logo {
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #94a3b8;
            margin-bottom: 12px;
            text-transform: uppercase;
        }
        .cover-title {
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 6px;
        }
        .cover-sub {
            font-size: 12px;
            color: #94a3b8;
        }

        /* ── Summary band ── */
        .summary-band {
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            padding: 20px 36px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .summary-item { }
        .summary-label {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #94a3b8;
            margin-bottom: 3px;
        }
        .summary-value {
            font-size: 14px;
            font-weight: 700;
            color: #1e293b;
        }
        .summary-total .summary-value {
            font-size: 20px;
            color: #16a34a;
        }

        /* ── Page body ── */
        .body-wrap {
            padding: 24px 36px;
        }

        /* ── Month section ── */
        .month-section {
            margin-bottom: 28px;
            page-break-inside: avoid;
        }
        .month-header {
            background: #1e293b;
            color: #ffffff;
            padding: 10px 14px;
            border-radius: 6px 6px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .month-name {
            font-size: 13px;
            font-weight: 700;
        }
        .month-employee {
            font-size: 10px;
            color: #cbd5e1;
        }
        .month-extra {
            font-size: 13px;
            font-weight: 700;
            color: #4ade80;
        }

        /* ── Table ── */
        table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #e2e8f0;
            border-top: none;
        }
        thead tr {
            background: #f1f5f9;
        }
        thead th {
            padding: 7px 10px;
            text-align: left;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #64748b;
            border-bottom: 1px solid #e2e8f0;
        }
        tbody tr {
            border-bottom: 1px solid #f1f5f9;
        }
        tbody tr:last-child {
            border-bottom: none;
        }
        tbody td {
            padding: 7px 10px;
            font-size: 10.5px;
            color: #334155;
        }
        .td-date { font-weight: 600; color: #1e293b; }
        .td-time { color: #475569; }
        .td-worked { color: #475569; }
        .td-extra { font-weight: 700; color: #16a34a; }
        .td-extra-zero { color: #cbd5e1; }

        /* ── Row tints ── */
        .row-fullday     { background: #ffffff; }
        .row-halfday     { background: #f0fdf4; }
        .row-halfincomp  { background: #fff1f2; }
        .row-quarter     { background: #eff6ff; }
        .row-tooshort    { background: #fff1f2; }
        .row-holiday     { background: #faf5ff; }
        .row-nightshift  { background: #eef2ff; }
        .row-stay        { background: #f0fdfa; }
        .row-leave       { background: #fff1f2; }
        .row-weeklyoff   { background: #faf5ff; }

        /* ── Status badge ── */
        .badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .badge-fullday   { background: #f1f5f9; color: #475569; }
        .badge-halfcomp  { background: #dcfce7; color: #15803d; }
        .badge-halfincomp{ background: #fee2e2; color: #dc2626; }
        .badge-quarter   { background: #dbeafe; color: #1d4ed8; }
        .badge-holiday   { background: #ede9fe; color: #7c3aed; }
        .badge-night     { background: #e0e7ff; color: #4338ca; }
        .badge-stay      { background: #ccfbf1; color: #0f766e; }
        .badge-tooshort  { background: #fee2e2; color: #dc2626; }
        .badge-leave     { background: #fee2e2; color: #e11d48; }
        .badge-weeklyoff { background: #ede9fe; color: #7c3aed; }

        /* ── Legend ── */
        .legend-wrap {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 12px 14px;
            margin-bottom: 20px;
        }
        .legend-title {
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #94a3b8;
            margin-bottom: 8px;
        }
        .legend-items {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }
        .legend-note {
            font-size: 9px;
            color: #94a3b8;
            margin-top: 8px;
        }

        /* ── Applied Rules ── */
        .rules-box {
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            margin-bottom: 20px;
            overflow: hidden;
        }
        .rules-header {
            background: #f1f5f9;
            padding: 8px 14px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #64748b;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .rules-status-badge {
            font-size: 9px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 10px;
        }
        .rules-status-active { background: #dcfce7; color: #15803d; }
        .rules-status-default { background: #f1f5f9; color: #64748b; }
        .rules-status-warn { background: #fef3c7; color: #92400e; }
        .rules-grid {
            display: flex;
            padding: 12px 14px;
            gap: 20px;
        }
        .rules-cell {
            flex: 1;
        }
        .rules-cell-label {
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #94a3b8;
            margin-bottom: 4px;
        }
        .rules-cell-value {
            font-size: 10px;
            font-weight: 600;
            color: #1e293b;
        }
        .rules-tag {
            display: inline-block;
            font-size: 8px;
            font-weight: 700;
            padding: 1px 5px;
            border-radius: 3px;
            margin: 1px;
        }
        .tag-off  { background: #fee2e2; color: #dc2626; }
        .tag-on   { background: #dcfce7; color: #15803d; }
        .tag-4th  { background: #ffedd5; color: #c2410c; }
        .rules-warn {
            background: #fffbeb;
            border-top: 1px solid #fde68a;
            padding: 8px 14px;
            font-size: 9px;
            color: #92400e;
        }

        /* ── Footer ── */
        .pdf-footer {
            margin-top: 30px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
        }

        /* Page break between months */
        .page-break { page-break-before: always; }
    </style>
</head>
<body>

@php
use App\Infrastructure\Utilities\TimeConverter;

$tc = app(TimeConverter::class);

$viewRecord = function ($rec) use ($tc) {
    return (object) [
        'date'         => $rec->date,
        'in_time'      => $tc->decimalToTime($rec->inTimeHours),
        'out_time'     => $tc->decimalToTime($rec->outTimeHours),
        'worked_hours' => $rec->workedHours->toHoursMinutes(),
        'extra_hours'  => $rec->extraHours->toHoursMinutes(),
        'status'       => $rec->status,
    ];
};

$rowClass = function (string $status): string {
    return match(true) {
        $status === 'Full Day'              => 'row-fullday',
        $status === 'Half Day (Completed)'  => 'row-halfday',
        $status === 'Half Day (Incomplete)' => 'row-halfincomp',
        $status === 'Quarter (Completed)'   => 'row-quarter',
        $status === 'Too Short'             => 'row-tooshort',
        $status === 'Holiday'               => 'row-holiday',
        $status === 'Holiday (Sunday)'      => 'row-holiday',
        $status === 'Holiday (4th Sat)'     => 'row-holiday',
        $status === 'Night Shift'           => 'row-nightshift',
        $status === 'Overnight (STAY)'      => 'row-stay',
        $status === 'Leave'                 => 'row-leave',
        str_starts_with($status, 'Weekly Off') => 'row-weeklyoff',
        default                             => 'row-fullday',
    };
};

$badgeClass = function (string $status): string {
    return match(true) {
        $status === 'Full Day'              => 'badge-fullday',
        $status === 'Half Day (Completed)'  => 'badge-halfcomp',
        $status === 'Half Day (Incomplete)' => 'badge-halfincomp',
        $status === 'Quarter (Completed)'   => 'badge-quarter',
        $status === 'Too Short'             => 'badge-tooshort',
        str_contains($status, 'Holiday')    => 'badge-holiday',
        $status === 'Night Shift'           => 'badge-night',
        $status === 'Overnight (STAY)'      => 'badge-stay',
        $status === 'Leave'                 => 'badge-leave',
        str_starts_with($status, 'Weekly Off') => 'badge-weeklyoff',
        default                             => 'badge-fullday',
    };
};

$displayLabel = function (string $status): string {
    return match($status) {
        'Holiday (Sunday)'   => 'Sunday (Extra)',
        'Holiday (4th Sat)'  => '4th Sat (Extra)',
        'Quarter (Completed)'=> 'Quarter Day',
        default              => $status,
    };
};

$firstName = $dataByMonth[0]['name']  ?? '';
$dept      = $dataByMonth[0]['dept']  ?? '';
$generated = now()->format('d M Y, h:i A');
@endphp

{{-- ── Cover Header ── --}}
<div class="cover">
    <div class="cover-logo">99iSolutions &nbsp;·&nbsp; Attendance Report</div>
    <div class="cover-title">Extra Hours Report</div>
    <div class="cover-sub">{{ $firstName }} &nbsp;·&nbsp; {{ $dept }} &nbsp;·&nbsp; Generated {{ $generated }}</div>
</div>

{{-- ── Summary Band ── --}}
<div class="summary-band">
    <div class="summary-item">
        <div class="summary-label">Employee</div>
        <div class="summary-value">{{ $firstName }}</div>
    </div>
    <div class="summary-item">
        <div class="summary-label">Department</div>
        <div class="summary-value">{{ $dept }}</div>
    </div>
    <div class="summary-item">
        <div class="summary-label">Months Processed</div>
        <div class="summary-value">{{ count($dataByMonth) }}</div>
    </div>
    <div class="summary-item summary-total">
        <div class="summary-label">Total Extra Hours</div>
        <div class="summary-value">{{ $overallTotalExtra }}</div>
    </div>
</div>

{{-- ── Body ── --}}
<div class="body-wrap">

    {{-- Legend --}}
    <div class="legend-wrap">
        <div class="legend-title">Status Legend</div>
        <div class="legend-items">
            @foreach([
                ['Full Day',           'badge-fullday'],
                ['Half Day',           'badge-halfcomp'],
                ['Quarter Day',        'badge-quarter'],
                ['Holiday / Off',      'badge-holiday'],
                ['Night Shift',        'badge-night'],
                ['Overnight (STAY)',   'badge-stay'],
                ['Too Short',          'badge-tooshort'],
                ['Leave / Absent',     'badge-leave'],
                ['Weekly Off',         'badge-weeklyoff'],
            ] as [$lbl, $cls])
            <span class="badge {{ $cls }}">{{ $lbl }}</span>
            @endforeach
        </div>
        <div class="legend-note">Quarter days are for reference only — not included in total extra hours.</div>
    </div>

    {{-- Applied Rules --}}
    @if(!empty($dataByMonth) && isset($dataByMonth[0]['applied_rules']))
    @php
        $rules = $dataByMonth[0]['applied_rules'];
        $fdH = (int)floor($rules['full_day_hours']);
        $fdM = (int)round(($rules['full_day_hours'] - $fdH) * 60);
        $hdH = (int)floor($rules['half_day_hours']);
        $hdM = (int)round(($rules['half_day_hours'] - $hdH) * 60);
        $fdLabel = $fdH . 'h' . ($fdM > 0 ? " {$fdM}m" : '');
        $hdLabel = $hdH . 'h' . ($hdM > 0 ? " {$hdM}m" : '');
    @endphp
    <div class="rules-box">
        <div class="rules-header">
            Rules Applied for This Report
            @if($rules['profile_found'] && $rules['profile_active'])
                <span class="rules-status-badge rules-status-active">Custom Profile Active</span>
            @elseif($rules['profile_found'] && !$rules['profile_active'])
                <span class="rules-status-badge rules-status-warn">No Active Rule for This Period</span>
            @else
                <span class="rules-status-badge rules-status-default">Global Defaults Applied</span>
            @endif
        </div>

        <div class="rules-grid">
            <div class="rules-cell">
                <div class="rules-cell-label">Shift</div>
                <div class="rules-cell-value">{{ $rules['shift_name'] }}</div>
            </div>
            <div class="rules-cell">
                <div class="rules-cell-label">Flexible Window</div>
                <div class="rules-cell-value">{{ $rules['flexible_window'] }}</div>
            </div>
            <div class="rules-cell">
                <div class="rules-cell-label">Full Day / Half Day</div>
                <div class="rules-cell-value">{{ $fdLabel }} &nbsp;/&nbsp; {{ $hdLabel }}</div>
            </div>
            <div class="rules-cell">
                <div class="rules-cell-label">Weekly Off</div>
                <div class="rules-cell-value">
                    @if(!empty($rules['weekly_offs']))
                        @foreach($rules['weekly_offs'] as $d)
                            <span class="rules-tag tag-off">{{ ucfirst($d) }}</span>
                        @endforeach
                    @else
                        <span style="color:#94a3b8;">Sunday (global)</span>
                    @endif
                </div>
            </div>
        </div>

        @if(!empty($rules['fourth_week_extra_offs']) || !empty($rules['working_day_overrides']))
        <div class="rules-grid" style="border-top:1px solid #f1f5f9; padding-top:8px;">
            @if(!empty($rules['fourth_week_extra_offs']))
            <div class="rules-cell">
                <div class="rules-cell-label">4th Week Extra Off</div>
                <div class="rules-cell-value">
                    @foreach($rules['fourth_week_extra_offs'] as $d)
                        <span class="rules-tag tag-4th">{{ ucfirst($d) }}</span>
                    @endforeach
                </div>
            </div>
            @endif
            @if(!empty($rules['working_day_overrides']))
            <div class="rules-cell">
                <div class="rules-cell-label">Working Day Override</div>
                <div class="rules-cell-value">
                    @foreach($rules['working_day_overrides'] as $d)
                        <span class="rules-tag tag-on">{{ ucfirst($d) }} ✓</span>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
        @endif

        @if(!$rules['profile_found'])
        <div class="rules-warn">
            No employee profile configured for {{ $firstName }} — global defaults applied.
            Visit the Employees section to configure custom rules.
        </div>
        @endif
    </div>
    @endif

    {{-- Month sections --}}
    @foreach ($dataByMonth as $i => $data)
    <div class="month-section {{ $i > 0 ? 'page-break' : '' }}">

        {{-- Month header --}}
        <div class="month-header">
            <div>
                <div class="month-name">{{ $data['month'] }}</div>
                <div class="month-employee">{{ $data['name'] }} &nbsp;·&nbsp; {{ $data['dept'] }}</div>
            </div>
            <div class="month-extra">{{ $data['total_extra_hours'] }}</div>
        </div>

        {{-- Attendance table --}}
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Check In</th>
                    <th>Check Out</th>
                    <th>Worked</th>
                    <th>Extra Hours</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data['results'] as $rec)
                @php
                    $row   = $viewRecord($rec);
                    $rCls  = $rowClass($row->status);
                    $bCls  = $badgeClass($row->status);
                    $label = $displayLabel($row->status);

                    $extraNum = (int) preg_replace('/[^0-9]/', '', $row->extra_hours);
                    $hasExtra = $extraNum > 0;

                    $isLeave = $row->status === 'Leave';
                @endphp
                <tr class="{{ $rCls }}">
                    <td class="td-date">{{ $row->date }}</td>
                    <td class="td-time">{{ $isLeave ? '—' : $row->in_time }}</td>
                    <td class="td-time">{{ $isLeave ? '—' : $row->out_time }}</td>
                    <td class="td-worked">{{ $isLeave ? '—' : $row->worked_hours }}</td>
                    <td>
                        @if($isLeave)
                            <span class="td-extra-zero">—</span>
                        @elseif($hasExtra)
                            <span class="td-extra">{{ $row->extra_hours }}</span>
                        @else
                            <span class="td-extra-zero">—</span>
                        @endif
                    </td>
                    <td><span class="badge {{ $bCls }}">{{ $label }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endforeach

    {{-- Footer --}}
    <div class="pdf-footer">
        99iSolutions &nbsp;·&nbsp; Attendance Calculator &nbsp;·&nbsp; Generated on {{ $generated }}
    </div>

</div>
</body>
</html>
