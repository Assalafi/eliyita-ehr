@extends('layouts.app')
@section('title', 'Doctor Reports')
@section('content')

<style>
:root{--rpt:#016634;--rpt-dk:#01552b;--rpt-lt:#e6f5ed;--rpt-border:#e2e8f0}
.rpt-page{font-size:14px}
.rpt-header{background:linear-gradient(135deg,var(--rpt-dk),var(--rpt));border-radius:16px;padding:24px 28px;color:#fff;margin-bottom:24px}
.rpt-header h4{font-weight:700;letter-spacing:-.3px;color:#fff;margin:0}
.rpt-header .subtitle{font-size:12px;opacity:.8;margin-top:4px}
.rpt-card{background:#fff;border-radius:14px;border:1px solid var(--rpt-border);box-shadow:0 1px 3px rgba(0,0,0,.04);overflow:hidden;margin-bottom:20px}
.rpt-card-header{padding:14px 20px;font-weight:600;font-size:13px;border-bottom:1px solid var(--rpt-border);display:flex;align-items:center;gap:8px;color:#1e293b}
.rpt-card-header .material-symbols-outlined{font-size:18px;color:var(--rpt)}
.rpt-card-body{padding:16px 20px}
.rpt-btn{display:inline-flex;align-items:center;gap:5px;padding:8px 16px;border-radius:8px;font-size:12px;font-weight:600;border:none;cursor:pointer;transition:all .15s;text-decoration:none}
.rpt-btn-primary{background:var(--rpt);color:#fff}.rpt-btn-primary:hover{background:var(--rpt-dk);color:#fff}
.rpt-btn-ghost{background:rgba(255,255,255,.15);color:#fff;border:1.5px solid rgba(255,255,255,.3)}.rpt-btn-ghost:hover{background:rgba(255,255,255,.25);color:#fff}

/* Stat cards */
.stat-card{background:#fff;border-radius:14px;border:1px solid var(--rpt-border);padding:20px;box-shadow:0 1px 3px rgba(0,0,0,.04);position:relative;overflow:hidden}
.stat-card::after{content:'';position:absolute;top:0;left:0;width:4px;height:100%;border-radius:4px 0 0 4px}
.stat-card.green::after{background:#059669}
.stat-card.blue::after{background:#2563eb}
.stat-card.amber::after{background:#d97706}
.stat-card.purple::after{background:#7c3aed}
.stat-card.rose::after{background:#e11d48}
.stat-card.teal::after{background:#0d9488}
.stat-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.stat-value{font-size:28px;font-weight:800;color:#1e293b;line-height:1}
.stat-label{font-size:11px;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:.4px;margin-top:4px}

/* Tables */
.rpt-table{width:100%;border-collapse:separate;border-spacing:0}
.rpt-table thead th{background:#f8fafc;padding:10px 14px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.5px;color:#64748b;border-bottom:2px solid var(--rpt-border)}
.rpt-table tbody td{padding:10px 14px;font-size:13px;border-bottom:1px solid #f1f5f9;vertical-align:middle}
.rpt-table tbody tr:hover{background:#f8fafb}
.rpt-table tbody tr:last-child td{border-bottom:none}

/* Progress bar */
.rpt-progress{height:6px;background:#f1f5f9;border-radius:3px;overflow:hidden;flex:1}
.rpt-progress-bar{height:100%;border-radius:3px;transition:width .3s}

/* Filter */
.filter-card{background:#fff;border-radius:14px;border:1px solid var(--rpt-border);padding:16px 20px;margin-bottom:20px;box-shadow:0 1px 3px rgba(0,0,0,.04)}
.filter-card input,.filter-card select{padding:7px 12px;border:1.5px solid var(--rpt-border);border-radius:8px;font-size:13px}
.filter-card input:focus,.filter-card select:focus{border-color:var(--rpt);outline:none;box-shadow:0 0 0 3px rgba(1,102,52,.1)}
.filter-card label{font-size:11px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:.3px;margin-bottom:4px;display:block}

/* Chart bar */
.chart-bar-row{display:flex;align-items:center;gap:10px;padding:6px 0}
.chart-bar-label{font-size:12px;font-weight:500;color:#475569;width:110px;flex-shrink:0;text-align:right}
.chart-bar-track{flex:1;height:24px;background:#f1f5f9;border-radius:6px;overflow:hidden;position:relative}
.chart-bar-fill{height:100%;border-radius:6px;display:flex;align-items:center;padding:0 8px;font-size:10px;font-weight:700;color:#fff;min-width:fit-content;transition:width .4s}
.chart-bar-count{font-size:12px;font-weight:700;color:#1e293b;width:36px;text-align:right;flex-shrink:0}

/* Outcome pills */
.outcome-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:12px}
.outcome-pill{border-radius:12px;padding:14px;text-align:center;border:1px solid var(--rpt-border)}
.outcome-pill .val{font-size:24px;font-weight:800;line-height:1}
.outcome-pill .lbl{font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.3px;margin-top:4px}
</style>

<div class="rpt-page">

{{-- Header --}}
<div class="rpt-header d-flex justify-content-between align-items-center flex-wrap gap-3">
  <div>
    <nav style="--bs-breadcrumb-divider:'/'" class="mb-2">
      <ol class="breadcrumb mb-0" style="font-size:12px">
        <li class="breadcrumb-item"><a href="{{ route('doctor.dashboard') }}" style="color:rgba(255,255,255,.7)">Doctor Station</a></li>
        <li class="breadcrumb-item active" style="color:#fff">Reports</li>
      </ol>
    </nav>
    <h4>Consultation Reports</h4>
    <div class="subtitle">{{ $startDate->format('d M Y') }} — {{ $endDate->format('d M Y') }}</div>
  </div>
  <a href="{{ route('doctor.dashboard') }}" class="rpt-btn rpt-btn-ghost">
    <span class="material-symbols-outlined" style="font-size:15px">arrow_back</span> Dashboard
  </a>
</div>

{{-- Date Filter --}}
<div class="filter-card">
  <form action="{{ route('doctor.reports') }}" method="GET" class="d-flex align-items-end gap-3 flex-wrap">
    <div>
      <label>Start Date</label>
      <input type="date" name="start_date" value="{{ request('start_date', $startDate->format('Y-m-d')) }}">
    </div>
    <div>
      <label>End Date</label>
      <input type="date" name="end_date" value="{{ request('end_date', $endDate->format('Y-m-d')) }}">
    </div>
    <button type="submit" class="rpt-btn rpt-btn-primary">
      <span class="material-symbols-outlined" style="font-size:14px">filter_list</span> Generate Report
    </button>
  </form>
</div>

{{-- Summary Stats --}}
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="stat-card blue">
      <div class="d-flex align-items-center gap-3">
        <div class="stat-icon" style="background:#dbeafe"><span class="material-symbols-outlined" style="font-size:22px;color:#2563eb">stethoscope</span></div>
        <div>
          <div class="stat-value">{{ $totalConsultations }}</div>
          <div class="stat-label">Total Consultations</div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card green">
      <div class="d-flex align-items-center gap-3">
        <div class="stat-icon" style="background:#dcfce7"><span class="material-symbols-outlined" style="font-size:22px;color:#059669">people</span></div>
        <div>
          <div class="stat-value">{{ $uniquePatients }}</div>
          <div class="stat-label">Unique Patients</div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card purple">
      <div class="d-flex align-items-center gap-3">
        <div class="stat-icon" style="background:#ede9fe"><span class="material-symbols-outlined" style="font-size:22px;color:#7c3aed">avg_pace</span></div>
        <div>
          <div class="stat-value">{{ $avgPerDay }}</div>
          <div class="stat-label">Avg / Day</div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card teal">
      <div class="d-flex align-items-center gap-3">
        <div class="stat-icon" style="background:#ccfbf1"><span class="material-symbols-outlined" style="font-size:22px;color:#0d9488">group</span></div>
        <div>
          <div class="stat-value">{{ $byDoctor->count() }}</div>
          <div class="stat-label">Active Doctors</div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Outcome Breakdown --}}
@if(count($byOutcome) > 0)
<div class="rpt-card mb-4">
  <div class="rpt-card-header">
    <span class="material-symbols-outlined">monitoring</span> Outcomes Breakdown
  </div>
  <div class="rpt-card-body">
    <div class="outcome-grid">
      @php
        $outcomeColors = [
          'Improved' => ['bg' => '#dcfce7', 'text' => '#059669'],
          'Follow-up' => ['bg' => '#fef3c7', 'text' => '#d97706'],
          'Refer' => ['bg' => '#dbeafe', 'text' => '#2563eb'],
          'Admitted' => ['bg' => '#ede9fe', 'text' => '#7c3aed'],
          'Discharged' => ['bg' => '#ccfbf1', 'text' => '#0d9488'],
          'Deceased' => ['bg' => '#fce7f3', 'text' => '#be185d'],
        ];
        $totalOutcomes = array_sum($byOutcome);
      @endphp
      @foreach($byOutcome as $outcome => $count)
        @php $color = $outcomeColors[$outcome] ?? ['bg' => '#f1f5f9', 'text' => '#475569']; @endphp
        <div class="outcome-pill" style="background:{{ $color['bg'] }}">
          <div class="val" style="color:{{ $color['text'] }}">{{ $count }}</div>
          <div class="lbl" style="color:{{ $color['text'] }}">{{ $outcome }}</div>
          <div style="font-size:10px;color:{{ $color['text'] }};opacity:.7;margin-top:2px">{{ $totalOutcomes > 0 ? round($count / $totalOutcomes * 100, 1) : 0 }}%</div>
        </div>
      @endforeach
    </div>
  </div>
</div>
@endif

<div class="row g-3">
  {{-- Consultations by Doctor --}}
  <div class="col-lg-6">
    <div class="rpt-card">
      <div class="rpt-card-header">
        <span class="material-symbols-outlined">group</span> Consultations by Doctor
      </div>
      <div class="rpt-card-body">
        @php $maxCount = $byDoctor->max('consultation_count') ?: 1; @endphp
        @forelse($byDoctor as $doctor)
        <div class="chart-bar-row">
          <div class="chart-bar-label">Dr. {{ Str::limit($doctor->name, 14) }}</div>
          <div class="chart-bar-track">
            <div class="chart-bar-fill" style="width:{{ ($doctor->consultation_count / $maxCount) * 100 }}%;background:var(--rpt)">
              {{ $totalConsultations > 0 ? round($doctor->consultation_count / $totalConsultations * 100) : 0 }}%
            </div>
          </div>
          <div class="chart-bar-count">{{ $doctor->consultation_count }}</div>
        </div>
        @empty
        <div class="text-center py-4" style="color:#94a3b8">
          <span class="material-symbols-outlined" style="font-size:36px;opacity:.4">group_off</span>
          <p class="mb-0 mt-2" style="font-size:13px">No consultations in this period</p>
        </div>
        @endforelse
      </div>
    </div>
  </div>

  {{-- Top 10 Diagnoses --}}
  <div class="col-lg-6">
    <div class="rpt-card">
      <div class="rpt-card-header">
        <span class="material-symbols-outlined">diagnosis</span> Top 10 Diagnoses
      </div>
      <div style="overflow-x:auto">
        <table class="rpt-table">
          <thead>
            <tr><th style="width:40px">#</th><th>Diagnosis</th><th style="text-align:right">Count</th></tr>
          </thead>
          <tbody>
            @forelse($topDiagnoses as $i => $diagnosis)
            <tr>
              <td>
                <span style="display:inline-flex;width:22px;height:22px;border-radius:6px;align-items:center;justify-content:center;font-size:10px;font-weight:700;background:{{ $i < 3 ? 'var(--rpt-lt)' : '#f1f5f9' }};color:{{ $i < 3 ? 'var(--rpt)' : '#64748b' }}">{{ $i + 1 }}</span>
              </td>
              <td>
                @if($diagnosis->icdCode)
                  <span style="display:inline-flex;padding:2px 8px;border-radius:12px;font-size:10px;font-weight:600;background:#f1f5f9;color:#475569;margin-right:6px">{{ $diagnosis->icdCode->code }}</span>
                  <span style="font-size:12px">{{ Str::limit($diagnosis->icdCode->description ?? $diagnosis->icdCode->name ?? '-', 30) }}</span>
                @else
                  <span style="font-size:12px;color:#94a3b8">Unknown</span>
                @endif
              </td>
              <td style="text-align:right;font-weight:700">{{ $diagnosis->count }}</td>
            </tr>
            @empty
            <tr><td colspan="3" class="text-center py-4" style="color:#94a3b8">
              <span class="material-symbols-outlined" style="font-size:36px;opacity:.4">search_off</span>
              <p class="mb-0 mt-2" style="font-size:13px">No diagnoses recorded</p>
            </td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

{{-- Daily Breakdown --}}
<div class="rpt-card">
  <div class="rpt-card-header">
    <span class="material-symbols-outlined">calendar_month</span> Daily Activity
  </div>
  <div style="overflow-x:auto">
    <table class="rpt-table">
      <thead>
        <tr>
          <th>Date</th>
          <th style="text-align:right">Consultations</th>
          <th style="width:40%">Volume</th>
          <th style="width:60px">Trend</th>
        </tr>
      </thead>
      <tbody>
        @php
          $prevCount = 0;
          $maxDaily = $dailyBreakdown->max('count') ?: 1;
        @endphp
        @forelse($dailyBreakdown as $day)
        <tr>
          <td style="font-weight:500">
            <span style="color:#1e293b">{{ \Carbon\Carbon::parse($day->date)->format('D') }}</span>
            <span style="color:#64748b;margin-left:4px">{{ \Carbon\Carbon::parse($day->date)->format('d M Y') }}</span>
          </td>
          <td style="text-align:right;font-weight:700">{{ $day->count }}</td>
          <td>
            <div class="d-flex align-items-center gap-2">
              <div class="rpt-progress">
                <div class="rpt-progress-bar" style="width:{{ ($day->count / $maxDaily) * 100 }}%;background:var(--rpt)"></div>
              </div>
              <span style="font-size:10px;color:#94a3b8;width:30px">{{ $maxDaily > 0 ? round(($day->count / $maxDaily) * 100) : 0 }}%</span>
            </div>
          </td>
          <td class="text-center">
            @if($loop->first)
              <span style="color:#94a3b8"><span class="material-symbols-outlined" style="font-size:18px;vertical-align:middle">remove</span></span>
            @elseif($day->count > $prevCount)
              <span style="color:#059669"><span class="material-symbols-outlined" style="font-size:18px;vertical-align:middle">trending_up</span></span>
            @elseif($day->count < $prevCount)
              <span style="color:#dc2626"><span class="material-symbols-outlined" style="font-size:18px;vertical-align:middle">trending_down</span></span>
            @else
              <span style="color:#94a3b8"><span class="material-symbols-outlined" style="font-size:18px;vertical-align:middle">trending_flat</span></span>
            @endif
          </td>
        </tr>
        @php $prevCount = $day->count; @endphp
        @empty
        <tr><td colspan="4" class="text-center py-4" style="color:#94a3b8">
          <span class="material-symbols-outlined" style="font-size:36px;opacity:.4">event_busy</span>
          <p class="mb-0 mt-2" style="font-size:13px">No data for this period</p>
        </td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

</div>
@endsection
