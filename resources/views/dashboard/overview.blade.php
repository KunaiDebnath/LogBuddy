@extends('layouts.app')

@section('title', 'Overview')
@section('breadcrumb', 'Overview')
@section('header_title', 'Dashboard Overview')

@section('content')
@php
  $maxVol = max(collect($volumeSeries)->max('count') ?? 1, 1);
  $xPositions = [40, 136, 232, 328, 424, 520, 620];
  $points = [];
  foreach ($volumeSeries as $idx => $pt) {
      $x = $xPositions[$idx] ?? (40 + $idx * 96);
      $y = 180 - (int) round(($pt['count'] / $maxVol) * 140);
      $points[] = ['x' => $x, 'y' => $y, 'label' => $pt['label'], 'count' => $pt['count']];
  }
  $linePath = collect($points)->map(fn ($p, $i) => ($i === 0 ? 'M' : 'L') . "{$p['x']},{$p['y']}")->implode(' ');
  $areaPath = $linePath ? "{$linePath} L620,180 L40,180 Z" : '';
  $peakCount = collect($volumeSeries)->max('count') ?? 0;

  $circumference = 414.69; // 2 * pi * 66
  $offset = 0;
@endphp

<!-- Date Filter Bar -->
<div class="flex flex-wrap items-center justify-between gap-4">
  <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Real-time ingestion metrics across all active API projects.</p>
  <div class="inline-flex items-center p-1 rounded bg-light-surface-container-low dark:bg-dark-surface-container-low border border-light-outline-variant dark:border-dark-outline-variant gap-1" role="group" aria-label="Date range filter">
    @foreach (['today' => 'Today', '7d' => '7 Days', '30d' => '30 Days'] as $key => $label)
      <a href="{{ route('dashboard', ['range' => $key]) }}"
         class="px-3 py-1 rounded-sm font-label text-label-md transition-colors duration-state-change {{ $range === $key ? 'bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest text-light-on-surface dark:text-dark-on-surface shadow-sm' : 'text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface' }}">
        {{ $label }}
      </a>
    @endforeach
  </div>
</div>

<!-- KPI Stat Cards -->
<section aria-label="Key metrics" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 items-stretch">
  <article class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-3">
    <header class="flex items-center justify-between gap-3">
      <h2 class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Total Projects</h2>
      <span class="w-9 h-9 rounded bg-light-primary-subtle dark:bg-dark-primary-subtle text-light-primary dark:text-dark-primary flex items-center justify-center">
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">folder</span>
      </span>
    </header>
    <div class="flex items-baseline justify-between gap-2">
      <p class="font-headline text-display-lg text-light-on-surface dark:text-dark-on-surface tabular-nums">{{ number_format($totalProjects) }}</p>
      <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm tabular-nums">{{ $activeProjects }} active</span>
    </div>
    <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ $activeProjects }} active, {{ $archivedProjects }} inactive</p>
  </article>

  <article class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-3">
    <header class="flex items-center justify-between gap-3">
      <h2 class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Total Activities</h2>
      <span class="w-9 h-9 rounded bg-light-primary-subtle dark:bg-dark-primary-subtle text-light-primary dark:text-dark-primary flex items-center justify-center">
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">bolt</span>
      </span>
    </header>
    <div class="flex items-baseline justify-between gap-2">
      <p class="font-headline text-display-lg text-light-on-surface dark:text-dark-on-surface tabular-nums">{{ number_format($totalActivities) }}</p>
      <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm tabular-nums">{{ strtoupper($range) }}</span>
    </div>
    <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Ingested over selected range</p>
  </article>

  <article class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-3">
    <header class="flex items-center justify-between gap-3">
      <h2 class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Active API Keys</h2>
      <span class="w-9 h-9 rounded bg-light-primary-subtle dark:bg-dark-primary-subtle text-light-primary dark:text-dark-primary flex items-center justify-center">
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">key</span>
      </span>
    </header>
    <div class="flex items-baseline justify-between gap-2">
      <p class="font-headline text-display-lg text-light-on-surface dark:text-dark-on-surface tabular-nums">{{ number_format($activeApiKeys) }}</p>
      <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-info-container text-on-info-container font-label text-label-sm tabular-nums">Active</span>
    </div>
    <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ $writeKeys }} write, {{ $readKeys }} read-only tokens</p>
  </article>

  <article class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-3">
    <header class="flex items-center justify-between gap-3">
      <h2 class="font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Activities Today</h2>
      <span class="w-9 h-9 rounded bg-light-primary-subtle dark:bg-dark-primary-subtle text-light-primary dark:text-dark-primary flex items-center justify-center">
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">trending_up</span>
      </span>
    </header>
    <div class="flex items-baseline justify-between gap-2">
      <p class="font-headline text-display-lg text-light-on-surface dark:text-dark-on-surface tabular-nums">{{ number_format($activitiesToday) }}</p>
      <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm tabular-nums">Live</span>
    </div>
    <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Events recorded since midnight</p>
  </article>
</section>

<!-- Charts Row -->
<section class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <!-- Line Chart -->
  <article class="lg:col-span-2 bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-6 shadow-sm flex flex-col gap-4">
    <header class="flex items-center justify-between gap-4">
      <div>
        <h2 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Activity Volume Over Time</h2>
        <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Daily event ingestion throughput (events/day)</p>
      </div>
      <span class="font-mono text-mono-sm text-light-primary dark:text-dark-primary bg-light-primary-subtle dark:bg-dark-primary-subtle px-2.5 py-1 rounded-full">Peak: {{ number_format($peakCount) }}/day</span>
    </header>
    <div class="w-full overflow-x-auto">
      <svg viewBox="0 0 640 220" class="w-full h-56" role="img" aria-label="Activity volume line chart">
        <defs>
          <linearGradient id="areaGrad" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#4F46E5" stop-opacity="0.18"></stop>
            <stop offset="100%" stop-color="#4F46E5" stop-opacity="0.0"></stop>
          </linearGradient>
        </defs>
        <line x1="40" y1="30" x2="620" y2="30" stroke="#E2E8F0" stroke-dasharray="3 3"></line>
        <line x1="40" y1="80" x2="620" y2="80" stroke="#E2E8F0" stroke-dasharray="3 3"></line>
        <line x1="40" y1="130" x2="620" y2="130" stroke="#E2E8F0" stroke-dasharray="3 3"></line>
        <line x1="40" y1="180" x2="620" y2="180" stroke="#E2E8F0"></line>

        <text x="32" y="34" text-anchor="end" font-size="11" fill="#64748B" font-family="Inter">{{ number_format($maxVol) }}</text>
        <text x="32" y="109" text-anchor="end" font-size="11" fill="#64748B" font-family="Inter">{{ number_format((int) round($maxVol / 2)) }}</text>
        <text x="32" y="184" text-anchor="end" font-size="11" fill="#64748B" font-family="Inter">0</text>

        @if ($areaPath)
          <path d="{{ $areaPath }}" fill="url(#areaGrad)"></path>
          <path d="{{ $linePath }}" fill="none" stroke="#4F46E5" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></path>
        @endif

        @foreach ($points as $i => $pt)
          <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="4" fill="#FFFFFF" stroke="#4F46E5" stroke-width="2">
            <title>{{ $pt['label'] }}: {{ $pt['count'] }} events</title>
          </circle>
          <text x="{{ $pt['x'] }}" y="202" text-anchor="{{ $i === count($points) - 1 ? 'end' : 'middle' }}" font-size="11" fill="#64748B" font-family="Inter">{{ $pt['label'] }}</text>
        @endforeach
      </svg>
    </div>
  </article>

  <!-- Donut Chart -->
  <article class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-6 shadow-sm flex flex-col justify-between gap-4">
    <header>
      <h2 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Event Distribution</h2>
      <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">Share by tracked event category</p>
    </header>
    <div class="flex items-center justify-center py-2">
      <svg viewBox="0 0 180 180" class="w-40 h-40" role="img" aria-label="Event distribution donut chart">
        <circle cx="90" cy="90" r="66" fill="none" stroke="#E2E8F0" stroke-width="20"></circle>
        @foreach ($eventDistribution as $slice)
          @php
            $dash = ($slice['percent'] / 100) * $circumference;
            $gap = max($circumference - $dash, 0);
          @endphp
          <circle cx="90" cy="90" r="66" fill="none" stroke="{{ $slice['color'] }}" stroke-width="20"
            stroke-dasharray="{{ number_format($dash, 2, '.', '') }} {{ number_format($gap, 2, '.', '') }}"
            stroke-dashoffset="-{{ number_format($offset, 2, '.', '') }}"
            transform="rotate(-90 90 90)"></circle>
          @php $offset += $dash; @endphp
        @endforeach
        <text x="90" y="86" text-anchor="middle" font-size="18" font-weight="700" fill="#0F172A" font-family="Inter">{{ number_format($totalActivities) }}</text>
        <text x="90" y="104" text-anchor="middle" font-size="11" fill="#475569" font-family="Inter">Total events</text>
      </svg>
    </div>
    <ul class="flex flex-col gap-2 text-body-sm">
      @forelse ($eventDistribution as $slice)
        <li class="flex items-center justify-between">
          <span class="inline-flex items-center gap-2 text-light-on-surface dark:text-dark-on-surface">
            <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $slice['color'] }}"></span>
            <span>{{ $slice['event'] }}</span>
          </span>
          <span class="font-mono text-mono-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">{{ $slice['percent'] }}%</span>
        </li>
      @empty
        <li class="font-body text-body-sm text-light-on-surface-variant text-center py-2">No events recorded yet.</li>
      @endforelse
    </ul>
  </article>
</section>

<!-- Recent Activity Table -->
<section class="flex flex-col gap-3">
  <div class="flex items-center justify-between gap-4">
    <h2 class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Recent Activity</h2>
    <a href="{{ route('activity-logs.index') }}" class="font-label text-label-lg text-light-primary dark:text-dark-primary hover:underline inline-flex items-center gap-1">
      <span>View all logs</span>
      <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
    </a>
  </div>

  <div class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md shadow-sm overflow-x-auto">
    <table class="w-full text-left border-collapse min-w-[680px]">
      <thead>
        <tr class="border-b border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container-low/60 dark:bg-dark-surface-container-low/60">
          <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Activity ID</th>
          <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">External User</th>
          <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Event</th>
          <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Project</th>
          <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Timestamp</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-light-outline-variant dark:divide-dark-outline-variant">
        @forelse ($recentActivities as $activity)
          <tr class="hover:bg-light-surface-container-low/50 dark:hover:bg-dark-surface-container-low/50 transition-colors duration-state-change">
            <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface dark:text-dark-on-surface tabular-nums">act_{{ $activity->id }}</td>
            <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ $activity->external_user_id }}</td>
            <td class="px-4 py-3"><span class="inline-flex items-center px-2 py-0.5 rounded-sm bg-light-primary-subtle text-light-on-primary-subtle font-mono text-mono-sm">{{ $activity->event }}</span></td>
            <td class="px-4 py-3 font-body text-body-sm text-light-on-surface dark:text-dark-on-surface">{{ $activity->project?->name ?? '—' }}</td>
            <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">{{ $activity->created_at?->format('Y-m-d H:i:s') }} UTC</td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="px-4 py-8 text-center font-body text-body-sm text-light-on-surface-variant">
              No activities logged yet. Create a project and send your first event via the API.
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection
