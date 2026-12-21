@extends('layouts.app')

@section('title', 'Analytics')
@section('breadcrumb', 'Analytics')
@section('header_title', 'Analytics')

@section('header_actions')
  <form method="GET" action="{{ route('analytics.index') }}">
    <select name="range" onchange="this.form.submit()" aria-label="Analytics date range"
      class="px-3 py-1.5 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-label text-label-md">
      <option value="30d" {{ $range === '30d' ? 'selected' : '' }}>Last 30 Days</option>
      <option value="7d" {{ $range === '7d' ? 'selected' : '' }}>Last 7 Days</option>
      <option value="90d" {{ $range === '90d' ? 'selected' : '' }}>Last 90 Days</option>
    </select>
  </form>
@endsection

@section('content')
@php
  $maxDay = max(collect($dailyTrends)->max('count') ?? 1, 1);
  $barX = [20, 92, 164, 236, 308, 380, 452];
@endphp

<!-- Summary Row -->
<section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
  <article class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-2">
    <span class="font-label text-label-md text-light-on-surface-variant">Total Activity Count</span>
    <span class="font-headline text-display-lg text-light-on-surface dark:text-dark-on-surface tabular-nums">{{ number_format($totalActivities) }}</span>
    <span class="font-body text-body-sm text-success">Last {{ $days }} days</span>
  </article>
  <article class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-2">
    <span class="font-label text-label-md text-light-on-surface-variant">Daily Average</span>
    <span class="font-headline text-display-lg text-light-on-surface dark:text-dark-on-surface tabular-nums">{{ number_format($dailyAverage) }}</span>
    <span class="font-body text-body-sm text-light-on-surface-variant">Events ingested per day</span>
  </article>
  <article class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-2">
    <span class="font-label text-label-md text-light-on-surface-variant">Unique External Users</span>
    <span class="font-headline text-display-lg text-light-on-surface dark:text-dark-on-surface tabular-nums">{{ number_format($uniqueExternalUsers) }}</span>
    <span class="font-body text-body-sm text-light-on-surface-variant">Across {{ $activeProjectsCount }} active projects</span>
  </article>
</section>

<!-- Daily Trends & Project Comparison -->
<section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <article class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-6 shadow-sm flex flex-col gap-4">
    <h2 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Daily Activity Trends</h2>
    <svg viewBox="0 0 560 180" class="w-full h-48" role="img" aria-label="Daily activity trend bars">
      @foreach ($dailyTrends as $idx => $trend)
        @php
          $h = max((int) round(($trend['count'] / $maxDay) * 130), $trend['count'] > 0 ? 8 : 2);
          $y = 160 - $h;
          $x = $barX[$idx] ?? (20 + $idx * 72);
          $fill = $trend['count'] === $maxDay && $trend['count'] > 0 ? '#4F46E5' : '#E2DFFF';
        @endphp
        <rect x="{{ $x }}" y="{{ $y }}" width="44" height="{{ $h }}" rx="6" fill="{{ $fill }}">
          <title>{{ $trend['day'] }}: {{ $trend['count'] }}</title>
        </rect>
        <text x="{{ $x + 22 }}" y="176" text-anchor="middle" font-size="11" fill="#64748B" font-family="Inter">{{ $trend['day'] }}</text>
      @endforeach
    </svg>
  </article>

  <article class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-6 shadow-sm flex flex-col gap-4">
    <h2 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Project-Wise Activity Comparison</h2>
    <div class="flex flex-col gap-4 pt-2">
      @forelse ($projectComparison as $proj)
        <div class="flex flex-col gap-1.5">
          <div class="flex justify-between text-body-sm">
            <span>{{ $proj['name'] }}</span>
            <span class="font-mono tabular-nums">{{ number_format($proj['count']) }}</span>
          </div>
          <div class="h-2.5 rounded-full bg-light-surface-container-low dark:bg-dark-surface-container-low overflow-hidden">
            <div class="h-full rounded-full {{ $proj['color'] }}" style="width: {{ $proj['percent'] }}%"></div>
          </div>
        </div>
      @empty
        <p class="font-body text-body-sm text-light-on-surface-variant py-4 text-center">No project activity data yet.</p>
      @endforelse
    </div>
  </article>
</section>

<!-- Most Active External Users -->
<section class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md shadow-sm overflow-x-auto">
  <div class="px-6 py-4 border-b border-light-outline-variant dark:border-dark-outline-variant">
    <h2 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Most Active External Users</h2>
  </div>
  <table class="w-full text-left border-collapse min-w-[600px]">
    <thead>
      <tr class="border-b border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container-low/60 dark:bg-dark-surface-container-low/60">
        <th class="px-6 py-3 font-label text-label-md text-light-on-surface-variant">External User ID</th>
        <th class="px-6 py-3 font-label text-label-md text-light-on-surface-variant">Top Event</th>
        <th class="px-6 py-3 font-label text-label-md text-light-on-surface-variant">Primary Project</th>
        <th class="px-6 py-3 font-label text-label-md text-light-on-surface-variant text-right">Events ({{ $days }}d)</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-light-outline-variant dark:divide-dark-outline-variant">
      @forelse ($topUsers as $u)
        <tr>
          <td class="px-6 py-3 font-mono text-mono-sm text-light-on-surface dark:text-dark-on-surface">{{ $u['external_user_id'] }}</td>
          <td class="px-6 py-3 font-mono text-mono-sm text-light-primary">{{ $u['top_event'] }}</td>
          <td class="px-6 py-3 font-body text-body-sm">{{ $u['project_name'] }}</td>
          <td class="px-6 py-3 font-mono text-mono-sm text-right tabular-nums">{{ number_format($u['total']) }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="4" class="px-6 py-8 text-center font-body text-body-sm text-light-on-surface-variant">No external user activity recorded in this period.</td>
        </tr>
      @endforelse
    </tbody>
  </table>
</section>
@endsection
