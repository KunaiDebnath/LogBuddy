@extends('layouts.app')

@section('title', $project->name)

@section('header_left')
  <a href="{{ route('projects.index') }}" aria-label="Back to projects" class="inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-on-surface">
    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
  </a>
  <div class="flex flex-col min-w-0">
    <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-light-on-surface-variant">
      <a href="{{ route('projects.index') }}" class="font-label text-label-md hover:underline">Projects</a>
      <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
      <span class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface truncate">{{ $project->name }}</span>
    </nav>
    <div class="flex items-center gap-2.5">
      <h1 class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface truncate">{{ $project->name }}</h1>
      @if ($project->status === 'active')
        <span role="status" class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">
          <span class="w-1.5 h-1.5 rounded-full bg-success" aria-hidden="true"></span>
          <span>Active</span>
        </span>
      @else
        <span role="status" class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-light-surface-container text-light-on-surface-variant font-label text-label-sm">
          <span class="w-1.5 h-1.5 rounded-full bg-light-outline" aria-hidden="true"></span>
          <span>Inactive</span>
        </span>
      @endif
    </div>
  </div>
@endsection

@section('header_actions')
  <a href="{{ route('api-keys.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-md shadow-sm hover:bg-light-primary-container">
    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">key</span>
    <span>Manage Keys</span>
  </a>
@endsection

@section('content')
@php
  $maxTp = max(collect($throughputSeries)->max('count') ?? 1, 1);
  $tpX = [30, 120, 210, 300, 390, 480, 580];
  $tpPoints = [];
  foreach ($throughputSeries as $i => $pt) {
      $tpPoints[] = [
          'x' => $tpX[$i] ?? 30,
          'y' => 150 - (int) round(($pt['count'] / $maxTp) * 110),
          'label' => $pt['label'],
          'count' => $pt['count'],
      ];
  }
  $tpPath = collect($tpPoints)->map(fn ($p, $i) => ($i === 0 ? 'M' : 'L') . "{$p['x']},{$p['y']}")->implode(' ');
@endphp

<!-- Project Meta Card -->
<section class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-6 shadow-sm grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
  <div>
    <span class="font-label text-label-md text-light-on-surface-variant block">Project ID</span>
    <span class="font-mono text-mono-md text-light-on-surface dark:text-dark-on-surface">prj_{{ $project->id }}</span>
  </div>
  <div>
    <span class="font-label text-label-md text-light-on-surface-variant block">Website URL</span>
    <a href="{{ $project->website_url }}" target="_blank" rel="noopener noreferrer" class="font-mono text-mono-md text-light-primary hover:underline break-all">{{ $project->website_url }}</a>
  </div>
  <div>
    <span class="font-label text-label-md text-light-on-surface-variant block">Total Activities</span>
    <span class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface tabular-nums">{{ number_format($project->activities_count) }}</span>
  </div>
  <div>
    <span class="font-label text-label-md text-light-on-surface-variant block">Active API Keys</span>
    <span class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface tabular-nums">{{ $project->active_keys_count }} keys</span>
  </div>
</section>

<!-- Tabs -->
<div class="border-b border-light-outline-variant dark:border-dark-outline-variant flex items-center gap-6" role="tablist">
  <button type="button" role="tab" aria-selected="true" data-tab="overview" class="tab-btn pb-3 border-b-2 border-light-primary text-light-primary font-label text-label-lg">Overview</button>
  <button type="button" role="tab" aria-selected="false" data-tab="keys" class="tab-btn pb-3 border-b-2 border-transparent text-light-on-surface-variant hover:text-light-on-surface font-label text-label-lg">API Keys ({{ $apiKeys->count() }})</button>
  <button type="button" role="tab" aria-selected="false" data-tab="logs" class="tab-btn pb-3 border-b-2 border-transparent text-light-on-surface-variant hover:text-light-on-surface font-label text-label-lg">Activity Logs</button>
</div>

<!-- Tab: Overview -->
<section id="panel-overview" role="tabpanel" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
  <div class="lg:col-span-2 bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-6 shadow-sm flex flex-col gap-4">
    <h2 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">7-Day Activity Throughput</h2>
    <svg viewBox="0 0 600 180" class="w-full h-44" role="img" aria-label="Project throughput chart">
      <line x1="30" y1="150" x2="580" y2="150" stroke="#E2E8F0"></line>
      @if ($tpPath)
        <path d="{{ $tpPath }}" fill="none" stroke="#4F46E5" stroke-width="2.5" stroke-linecap="round"></path>
      @endif
      @foreach ($tpPoints as $pt)
        <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="4" fill="#4F46E5">
          <title>{{ $pt['label'] }}: {{ $pt['count'] }}</title>
        </circle>
        <text x="{{ $pt['x'] }}" y="170" text-anchor="middle" font-size="11" fill="#64748B" font-family="Inter">{{ $pt['label'] }}</text>
      @endforeach
    </svg>
  </div>
  <div class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-6 shadow-sm flex flex-col gap-4">
    <h2 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">API Key Summary</h2>
    <ul class="flex flex-col gap-3">
      @forelse ($apiKeys->take(4) as $key)
        <li class="flex items-center justify-between py-2 border-b last:border-b-0 border-light-outline-variant dark:border-dark-outline-variant">
          <div>
            <p class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">{{ $key->name }}</p>
            <p class="font-mono text-mono-sm text-light-on-surface-variant">{{ ucfirst($key->permission) }} • {{ $key->last_used_at ? 'Used ' . $key->last_used_at->diffForHumans() : 'Never used' }}</p>
          </div>
          @if ($key->status === 'active')
            <span class="px-2 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Active</span>
          @else
            <span class="px-2 py-0.5 rounded-full bg-light-error-container text-light-on-error-container font-label text-label-sm">Revoked</span>
          @endif
        </li>
      @empty
        <li class="font-body text-body-sm text-light-on-surface-variant py-4 text-center">No API keys created for this project yet.</li>
      @endforelse
    </ul>
  </div>
</section>

<!-- Tab: API Keys -->
<section id="panel-keys" role="tabpanel" hidden class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md shadow-sm overflow-x-auto">
  <table class="w-full text-left border-collapse min-w-[600px]">
    <thead>
      <tr class="border-b border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container-low/60 dark:bg-dark-surface-container-low/60">
        <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Key Name</th>
        <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Permission</th>
        <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Status</th>
        <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Last Used</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-light-outline-variant dark:divide-dark-outline-variant">
      @forelse ($apiKeys as $key)
        <tr>
          <td class="px-4 py-3 font-label text-label-md text-light-on-surface dark:text-dark-on-surface">{{ $key->name }}</td>
          <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface-variant">{{ ucfirst($key->permission) }}</td>
          <td class="px-4 py-3">
            @if ($key->status === 'active')
              <span class="px-2 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Active</span>
            @else
              <span class="px-2 py-0.5 rounded-full bg-light-error-container text-light-on-error-container font-label text-label-sm">Revoked</span>
            @endif
          </td>
          <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface-variant">{{ $key->last_used_at?->format('Y-m-d H:i') ?? 'Never' }}</td>
        </tr>
      @empty
        <tr><td colspan="4" class="px-4 py-8 text-center font-body text-body-sm text-light-on-surface-variant">No API keys found.</td></tr>
      @endforelse
    </tbody>
  </table>
</section>

<!-- Tab: Activity Logs -->
<section id="panel-logs" role="tabpanel" hidden class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md shadow-sm overflow-x-auto">
  <table class="w-full text-left border-collapse min-w-[600px]">
    <thead>
      <tr class="border-b border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container-low/60 dark:bg-dark-surface-container-low/60">
        <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Activity ID</th>
        <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Event</th>
        <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">External User</th>
        <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Timestamp</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-light-outline-variant dark:divide-dark-outline-variant">
      @forelse ($activities as $act)
        <tr>
          <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface dark:text-dark-on-surface">act_{{ $act->id }}</td>
          <td class="px-4 py-3 font-mono text-mono-sm text-light-primary">{{ $act->event }}</td>
          <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface-variant">{{ $act->external_user_id }}</td>
          <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface-variant">{{ $act->created_at?->format('Y-m-d H:i:s') }} UTC</td>
        </tr>
      @empty
        <tr><td colspan="4" class="px-4 py-8 text-center font-body text-body-sm text-light-on-surface-variant">No activities logged for this project yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</section>
@endsection

@push('scripts')
<script>
  (function () {
    const tabs = document.querySelectorAll('.tab-btn');
    const panels = {
      overview: document.getElementById('panel-overview'),
      keys: document.getElementById('panel-keys'),
      logs: document.getElementById('panel-logs'),
    };
    tabs.forEach((btn) => {
      btn.addEventListener('click', () => {
        tabs.forEach((t) => {
          t.classList.remove('border-light-primary', 'text-light-primary');
          t.classList.add('border-transparent', 'text-light-on-surface-variant');
          t.setAttribute('aria-selected', 'false');
        });
        btn.classList.add('border-light-primary', 'text-light-primary');
        btn.classList.remove('border-transparent', 'text-light-on-surface-variant');
        btn.setAttribute('aria-selected', 'true');
        Object.keys(panels).forEach((k) => {
          panels[k].hidden = k !== btn.dataset.tab;
        });
      });
    });
  })();
</script>
@endpush
