{{-- Professional PDF — DomPDF safe: table-based layout, no flexbox --}}
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Attendance Report</title>
<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family: 'DejaVu Sans', Arial, sans-serif;
    font-size: 10px;
    color: #1e293b;
    background: #fff;
    line-height: 1.5;
}

/* ── COVER ── */
.cover-bar   { background: #334155; height: 5px; }
.cover-body  { background: #0f172a; padding: 30px 32px 26px; }
.cover-brand { font-size: 9px; font-weight: 700; letter-spacing: 2px; color: #64748b; text-transform: uppercase; margin-bottom: 14px; }
.cover-title { font-size: 28px; font-weight: 700; color: #fff; letter-spacing: -0.5px; margin-bottom: 5px; }
.cover-meta  { font-size: 11px; color: #64748b; }
.cover-meta span { color: #94a3b8; }
.cover-gen   { font-size: 9px; color: #475569; text-align: right; }
.cover-gen b { color: #94a3b8; display: block; font-size: 8px; text-transform: uppercase; letter-spacing: 0.8px; margin-bottom: 2px; }

/* ── SUMMARY TABLE ── */
.summary-table { width: 100%; border-collapse: collapse; border-bottom: 2px solid #e2e8f0; }
.summary-table td { padding: 14px 22px; vertical-align: top; border-right: 1px solid #e2e8f0; }
.summary-table td:last-child { border-right: none; }
.summary-table .highlight { background: #f0fdf4; }
.s-lbl { font-size: 7.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.9px; color: #94a3b8; margin-bottom: 4px; }
.s-val { font-size: 14px; font-weight: 700; color: #1e293b; }
.s-val-big { font-size: 24px; font-weight: 800; color: #16a34a; }

/* ── BODY ── */
.body { padding: 18px 32px 28px; }

/* ── SECTION TITLE ── */
.sec-title {
    font-size: 8px; font-weight: 700; text-transform: uppercase;
    letter-spacing: 1.2px; color: #64748b;
    border-bottom: 2px solid #e2e8f0;
    padding-bottom: 5px; margin-bottom: 11px; margin-top: 18px;
}
.sec-title:first-child { margin-top: 0; }

/* ── RULES BOX ── */
.rules-box { border: 1px solid #e2e8f0; border-radius: 6px; margin-bottom: 14px; overflow: hidden; }
.rules-head-table { width: 100%; border-collapse: collapse; background: #f8fafc; border-bottom: 1px solid #e2e8f0; }
.rules-head-table td { padding: 8px 14px; }
.rules-head-label { font-size: 8px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: #64748b; }
.rules-badge { font-size: 8px; font-weight: 700; padding: 2px 9px; border-radius: 20px; }
.rb-active  { background: #dcfce7; color: #15803d; }
.rb-default { background: #f1f5f9; color: #64748b; }
.rb-warn    { background: #fef3c7; color: #92400e; }

.rules-grid-table { width: 100%; border-collapse: collapse; }
.rules-grid-table td { padding: 10px 14px; vertical-align: top; border-right: 1px solid #f1f5f9; }
.rules-grid-table td:last-child { border-right: none; }
.rc-lbl { font-size: 7.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; color: #94a3b8; margin-bottom: 4px; }
.rc-val { font-size: 10px; font-weight: 600; color: #1e293b; }
.r-tag { display: inline-block; font-size: 8px; font-weight: 700; padding: 1px 6px; border-radius: 3px; margin: 1px; }
.r-off { background: #fee2e2; color: #dc2626; }
.r-on  { background: #dcfce7; color: #15803d; }
.r-4th { background: #ffedd5; color: #c2410c; }

.rules-warn { background: #fffbeb; border-top: 1px solid #fde68a; padding: 7px 14px; font-size: 8.5px; color: #92400e; }

/* ── LEGEND ── */
.legend-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 9px 14px; margin-bottom: 14px; }
.legend-lbl { font-size: 7.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: #94a3b8; margin-bottom: 7px; }
.legend-note { font-size: 8px; color: #94a3b8; margin-top: 6px; font-style: italic; }

/* ── BADGE ── */
.badge { display: inline-block; padding: 2px 7px; border-radius: 4px; font-size: 8.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.3px; }
.b-full   { background: #f1f5f9; color: #475569; }
.b-half   { background: #dcfce7; color: #15803d; }
.b-halfi  { background: #fee2e2; color: #dc2626; }
.b-qtr    { background: #dbeafe; color: #1d4ed8; }
.b-hol    { background: #ede9fe; color: #7c3aed; }
.b-night  { background: #e0e7ff; color: #4338ca; }
.b-stay   { background: #ccfbf1; color: #0f766e; }
.b-short  { background: #fee2e2; color: #b91c1c; }
.b-leave  { background: #fce7f3; color: #be185d; }
.b-wkoff  { background: #ede9fe; color: #7c3aed; }

/* ── MONTH SECTION ── */
.month-section { margin-bottom: 24px; }
.page-break    { page-break-before: always; }

.month-head-table { width: 100%; border-collapse: collapse; background: #1e293b; border-radius: 7px 7px 0 0; }
.month-head-table td { padding: 11px 16px; }
.m-name { font-size: 13px; font-weight: 700; color: #fff; }
.m-meta { font-size: 9px; color: #94a3b8; margin-top: 1px; }
.m-extra-lbl { font-size: 7.5px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px; text-align: right; }
.m-extra-val { font-size: 18px; font-weight: 800; color: #4ade80; text-align: right; }

.month-stats-table { width: 100%; border-collapse: collapse; background: #f8fafc; border: 1px solid #e2e8f0; border-top: none; border-bottom: none; }
.month-stats-table td { padding: 8px 18px; border-right: 1px solid #e2e8f0; }
.month-stats-table td:last-child { border-right: none; }
.ms-n   { font-size: 20px; font-weight: 800; color: #1e293b; line-height: 1.2; }
.ms-n.red { color: #e11d48; }
.ms-lbl { font-size: 8px; text-transform: uppercase; letter-spacing: 0.6px; color: #94a3b8; margin-top: 1px; }

/* ── DATA TABLE ── */
.data-table { width: 100%; border-collapse: collapse; border: 1px solid #e2e8f0; border-top: none; }
.data-table thead tr { background: #f1f5f9; }
.data-table thead th {
    padding: 7px 11px; text-align: left;
    font-size: 8px; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.5px;
    color: #64748b; border-bottom: 1px solid #e2e8f0;
}
.data-table tbody tr { border-bottom: 1px solid #f1f5f9; page-break-inside: avoid; }
.data-table tbody tr:last-child { border-bottom: none; }
.data-table tbody td { padding: 6.5px 11px; font-size: 10px; color: #334155; }

.td-date   { font-weight: 700; color: #0f172a; }
.td-time   { color: #64748b; }
.td-worked { color: #64748b; }
.td-extra  { font-weight: 800; color: #16a34a; }
.td-zero   { color: #cbd5e1; }

/* Row tints */
.r-normal  { background: #fff; }
.r-half    { background: #f0fdf4; }
.r-halfi   { background: #fff1f2; }
.r-qtr     { background: #eff6ff; }
.r-short   { background: #fff1f2; }
.r-hol     { background: #faf5ff; }
.r-night   { background: #eef2ff; }
.r-stay    { background: #f0fdfa; }
.r-leave   { background: #fef2f2; }
.r-wkoff   { background: #faf5ff; }

/* ── FOOTER ── */
.footer-table { width: 100%; border-collapse: collapse; margin-top: 22px; padding-top: 10px; border-top: 1px solid #e2e8f0; }
.footer-table td { padding: 8px 0 0; }
.footer-brand { font-size: 8.5px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; }
.footer-right { font-size: 8px; color: #cbd5e1; text-align: right; }
.footer-bar   { background: #0f172a; height: 3px; border-radius: 2px; margin-top: 8px; }
</style>
</head>
<body>

@php
use App\Infrastructure\Utilities\TimeConverter;
$tc        = app(TimeConverter::class);
$firstName = $dataByMonth[0]['name'] ?? '';
$dept      = $dataByMonth[0]['dept'] ?? '';
$generated = now()->format('d M Y, h:i A');

$viewRecord = function($rec) use ($tc) {
    return (object)[
        'date'         => $rec->date,
        'in_time'      => $tc->decimalToTime($rec->inTimeHours),
        'out_time'     => $tc->decimalToTime($rec->outTimeHours),
        'worked_hours' => $rec->workedHours->toHoursMinutes(),
        'extra_hours'  => $rec->extraHours->toHoursMinutes(),
        'status'       => $rec->status,
    ];
};

$rowCls = fn(string $s) => match(true) {
    $s === 'Full Day'              => 'r-normal',
    $s === 'Half Day (Completed)'  => 'r-half',
    $s === 'Half Day (Incomplete)' => 'r-halfi',
    $s === 'Quarter (Completed)'   => 'r-qtr',
    $s === 'Too Short'             => 'r-short',
    str_contains($s,'Holiday')     => 'r-hol',
    $s === 'Night Shift'           => 'r-night',
    $s === 'Overnight (STAY)'      => 'r-stay',
    $s === 'Leave'                 => 'r-leave',
    str_starts_with($s,'Weekly Off') => 'r-wkoff',
    default => 'r-normal',
};

$bdgCls = fn(string $s) => match(true) {
    $s === 'Full Day'              => 'b-full',
    $s === 'Half Day (Completed)'  => 'b-half',
    $s === 'Half Day (Incomplete)' => 'b-halfi',
    $s === 'Quarter (Completed)'   => 'b-qtr',
    str_contains($s,'Holiday')     => 'b-hol',
    $s === 'Night Shift'           => 'b-night',
    $s === 'Overnight (STAY)'      => 'b-stay',
    $s === 'Too Short'             => 'b-short',
    $s === 'Leave'                 => 'b-leave',
    str_starts_with($s,'Weekly Off') => 'b-wkoff',
    default => 'b-full',
};

$lbl = fn(string $s) => match($s) {
    'Holiday (Sunday)'    => 'Sunday',
    'Holiday (4th Sat)'   => '4th Sat',
    'Quarter (Completed)' => 'Quarter',
    'Half Day (Completed)'  => 'Half Day',
    'Half Day (Incomplete)' => 'Incomplete',
    'Overnight (STAY)'    => 'Overnight',
    default => $s,
};
@endphp

{{-- ── COVER ── --}}
<div class="cover-bar"></div>
<div class="cover-body">
    <table width="100%" style="border-collapse:collapse;">
        <tr>
            <td style="vertical-align:top;">
                <div class="cover-brand">99iSolutions &nbsp;·&nbsp; Attendance Calculator</div>
                <div class="cover-title">Extra Hours Report</div>
                <div class="cover-meta">
                    <span>{{ $firstName }}</span> &nbsp;·&nbsp;
                    <span>{{ $dept }}</span> &nbsp;·&nbsp;
                    <span>{{ count($dataByMonth) }} month{{ count($dataByMonth)!==1?'s':'' }}</span>
                </div>
            </td>
            <td style="text-align:right; vertical-align:top; width:160px;">
                <div class="cover-gen">
                    <b>Generated</b>
                    {{ $generated }}
                </div>
            </td>
        </tr>
    </table>
</div>

{{-- ── SUMMARY ── --}}
<table class="summary-table">
    <tr>
        <td style="width:25%;">
            <div class="s-lbl">Employee</div>
            <div class="s-val">{{ $firstName }}</div>
        </td>
        <td style="width:20%;">
            <div class="s-lbl">Department</div>
            <div class="s-val">{{ $dept }}</div>
        </td>
        <td style="width:20%;">
            <div class="s-lbl">Months Processed</div>
            <div class="s-val">{{ count($dataByMonth) }}</div>
        </td>
        <td class="highlight" style="width:35%;">
            <div class="s-lbl">Total Extra Hours</div>
            <div class="s-val-big">{{ $overallTotalExtra }}</div>
        </td>
    </tr>
</table>

{{-- ── BODY ── --}}
<div class="body">

    {{-- Applied Rules --}}
    @if(!empty($dataByMonth) && isset($dataByMonth[0]['applied_rules']))
    @php
        $rules = $dataByMonth[0]['applied_rules'];
        $fdH   = (int)floor($rules['full_day_hours']);
        $fdM   = (int)round(($rules['full_day_hours'] - $fdH)*60);
        $hdH   = (int)floor($rules['half_day_hours']);
        $hdM   = (int)round(($rules['half_day_hours'] - $hdH)*60);
        $fdLbl = $fdH.'h'.($fdM>0?" {$fdM}m":'');
        $hdLbl = $hdH.'h'.($hdM>0?" {$hdM}m":'');
    @endphp
    <div class="sec-title">Calculation Rules</div>
    <div class="rules-box">
        <table class="rules-head-table">
            <tr>
                <td><span class="rules-head-label">Rules Applied for This Report</span></td>
                <td style="text-align:right;">
                    @if($rules['profile_found'] && $rules['profile_active'])
                        <span class="rules-badge rb-active">&#10003; Custom Profile Active</span>
                    @elseif($rules['profile_found'] && !$rules['profile_active'])
                        <span class="rules-badge rb-warn">&#9888; No Active Rule for Period</span>
                    @else
                        <span class="rules-badge rb-default">Global Defaults Applied</span>
                    @endif
                </td>
            </tr>
        </table>
        <table class="rules-grid-table">
            <tr>
                <td style="width:20%;">
                    <div class="rc-lbl">Shift</div>
                    <div class="rc-val">{{ $rules['shift_name'] }}</div>
                </td>
                <td style="width:18%;">
                    <div class="rc-lbl">Check-in Window</div>
                    <div class="rc-val">{{ $rules['flexible_window'] }}</div>
                </td>
                <td style="width:14%;">
                    <div class="rc-lbl">Full Day</div>
                    <div class="rc-val">{{ $fdLbl }}</div>
                </td>
                <td style="width:14%;">
                    <div class="rc-lbl">Half Day</div>
                    <div class="rc-val">{{ $hdLbl }}</div>
                </td>
                <td style="width:18%;">
                    <div class="rc-lbl">Weekly Off</div>
                    <div class="rc-val">
                        @if(!empty($rules['weekly_offs']))
                            @foreach($rules['weekly_offs'] as $d)
                                <span class="r-tag r-off">{{ ucfirst($d) }}</span>
                            @endforeach
                        @else
                            <span style="color:#94a3b8;">Sunday (global)</span>
                        @endif
                    </div>
                </td>
                @if(!empty($rules['working_day_overrides']))
                <td style="width:16%;">
                    <div class="rc-lbl">Working Override</div>
                    <div class="rc-val">
                        @foreach($rules['working_day_overrides'] as $d)
                            <span class="r-tag r-on">{{ ucfirst($d) }}</span>
                        @endforeach
                    </div>
                </td>
                @endif
            </tr>
        </table>
        @if(!$rules['profile_found'])
        <div class="rules-warn">
            &#9888; No profile configured for {{ $firstName }} — global defaults applied (Sunday off, 4th Saturday off, 8h 55m full day).
        </div>
        @endif
    </div>
    @endif

    {{-- Legend --}}
    <div class="sec-title">Status Legend</div>
    <div class="legend-box">
        <div>
            @foreach([
                ['Full Day','b-full'],['Half Day','b-half'],['Incomplete','b-halfi'],
                ['Quarter','b-qtr'],['Holiday','b-hol'],['Night Shift','b-night'],
                ['Overnight','b-stay'],['Too Short','b-short'],['Leave','b-leave'],['Weekly Off','b-wkoff'],
            ] as [$l,$c])
                <span class="badge {{ $c }}">{{ $l }}</span>&nbsp;
            @endforeach
        </div>
        <div class="legend-note">Quarter days are for reference only — not included in total extra hours calculation.</div>
    </div>

    {{-- Month Sections --}}
    @foreach($dataByMonth as $i => $data)
    @php
        $results    = $data['results'];
        $leaveCnt   = collect($results)->filter(fn($r)=>$r->status==='Leave')->count();
        $workCnt    = collect($results)->filter(fn($r)=>$r->status!=='Leave')->count();
        preg_match('/(\d+) hrs (\d+) mins/', $data['total_extra_hours'], $em);
        $mH = (int)($em[1]??0); $mM = (int)($em[2]??0);
        $mDisp = $mH>0 ? "{$mH}h ".str_pad($mM,2,'0',STR_PAD_LEFT)."m" : "{$mM}m";
    @endphp

    <div class="month-section {{ $i>0?'page-break':'' }}">

        {{-- Month header --}}
        <table class="month-head-table">
            <tr>
                <td>
                    <div class="m-name">{{ $data['month'] }}</div>
                    <div class="m-meta">{{ $data['name'] }} &nbsp;·&nbsp; {{ $data['dept'] }}</div>
                </td>
                <td style="text-align:right; width:130px;">
                    <div class="m-extra-lbl">Extra Hours</div>
                    <div class="m-extra-val">{{ $mDisp }}</div>
                </td>
            </tr>
        </table>

        {{-- Stats strip --}}
        <table class="month-stats-table">
            <tr>
                <td style="width:120px;">
                    <div class="ms-n">{{ $workCnt }}</div>
                    <div class="ms-lbl">Working Days</div>
                </td>
                @if($leaveCnt > 0)
                <td style="width:100px;">
                    <div class="ms-n red">{{ $leaveCnt }}</div>
                    <div class="ms-lbl">Leave Days</div>
                </td>
                @endif
                <td></td>
            </tr>
        </table>

        {{-- Data table --}}
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width:60px;">Date</th>
                    <th style="width:80px;">Check In</th>
                    <th style="width:80px;">Check Out</th>
                    <th style="width:90px;">Worked</th>
                    <th style="width:70px;">Extra</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($results as $rec)
                @php
                    $row     = $viewRecord($rec);
                    $isLeave = $row->status === 'Leave';
                    preg_match('/(\d+) hrs (\d+) mins/', $row->extra_hours, $xm);
                    $xH = (int)($xm[1]??0); $xM = (int)($xm[2]??0);
                    $hasX   = $xH>0||$xM>0;
                    $xDisp  = $xH>0 ? "+{$xH}h ".str_pad($xM,2,'0',STR_PAD_LEFT)."m" : "+{$xM}m";
                @endphp
                <tr class="{{ $rowCls($row->status) }}">
                    <td class="td-date">{{ $row->date }}</td>
                    <td class="td-time">{{ $isLeave?'—':$row->in_time }}</td>
                    <td class="td-time">{{ $isLeave?'—':$row->out_time }}</td>
                    <td class="td-worked">{{ $isLeave?'—':$row->worked_hours }}</td>
                    <td>
                        @if($hasX && !$isLeave)
                            <span class="td-extra">{{ $xDisp }}</span>
                        @else
                            <span class="td-zero">—</span>
                        @endif
                    </td>
                    <td><span class="badge {{ $bdgCls($row->status) }}">{{ $lbl($row->status) }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endforeach

    {{-- Footer --}}
    <table class="footer-table">
        <tr>
            <td><div class="footer-brand">99iSolutions &nbsp;·&nbsp; Attendance Calculator</div></td>
            <td><div class="footer-right">Generated on {{ $generated }}</div></td>
        </tr>
    </table>
    <div class="footer-bar"></div>

</div>
</body>
</html>
