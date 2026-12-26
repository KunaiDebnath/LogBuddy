@extends('layouts.app')

@section('title', 'Activity Logs')
@section('breadcrumb', 'Activity Logs')
@section('header_title', 'Activity Logs')

@section('content')
<!-- Filter Bar -->
<form method="GET" action="{{ route('activity-logs.index') }}" aria-label="Log filters"
  class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-4 shadow-sm flex flex-col gap-3">
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
    <div class="relative flex items-center">
      <span class="material-symbols-outlined text-[18px] text-light-outline absolute left-3 pointer-events-none" aria-hidden="true">search</span>
      <input name="search" type="search" value="{{ request('search') }}" placeholder="Search description or ID..."
        class="w-full pl-9 pr-3 py-2 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-body text-body-sm focus:border-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
    </div>
    <select name="project_id" onchange="this.form.submit()" aria-label="Filter by project"
      class="px-3 py-2 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-body text-body-sm focus:border-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
      <option value="">All Projects</option>
      @foreach ($projects as $project)
        <option value="{{ $project->id }}" {{ (string) request('project_id') === (string) $project->id ? 'selected' : '' }}>{{ $project->name }}</option>
      @endforeach
    </select>
    <input name="external_user_id" type="text" value="{{ request('external_user_id') }}" placeholder="External User ID (e.g. usr_...)"
      class="px-3 py-2 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-mono text-mono-sm focus:border-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
    <select name="event" onchange="this.form.submit()" aria-label="Filter by event type"
      class="px-3 py-2 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-body text-body-sm focus:border-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
      <option value="">All Event Types</option>
      @foreach ($eventTypes as $eventType)
        <option value="{{ $eventType }}" {{ request('event') === $eventType ? 'selected' : '' }}>{{ $eventType }}</option>
      @endforeach
    </select>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
    <label class="flex flex-col gap-1">
      <span class="font-label text-label-md text-light-on-surface-variant">From date</span>
      <input name="from" type="date" value="{{ request('from') }}" aria-label="From date"
        class="w-full px-3 py-2 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-body text-body-sm focus:border-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
    </label>
    <label class="flex flex-col gap-1">
      <span class="font-label text-label-md text-light-on-surface-variant">To date</span>
      <input name="to" type="date" value="{{ request('to') }}" aria-label="To date"
        class="w-full px-3 py-2 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-body text-body-sm focus:border-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
    </label>
    <label class="flex flex-col gap-1">
      <span class="font-label text-label-md text-light-on-surface-variant">Rows per page</span>
      <select name="per_page" onchange="this.form.submit()" aria-label="Rows per page"
        class="w-full px-3 py-2 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-body text-body-sm focus:border-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
        @foreach ([10, 20, 50, 100] as $size)
          <option value="{{ $size }}" {{ (int) ($perPage ?? 20) === $size ? 'selected' : '' }}>{{ $size }} per page</option>
        @endforeach
      </select>
    </label>
    <div class="flex items-center gap-2">
      <button type="submit" class="flex-1 px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-md">Apply Filters</button>
      @if (request()->hasAny(['search', 'project_id', 'external_user_id', 'event', 'from', 'to', 'per_page']))
        <a href="{{ route('activity-logs.index') }}" class="px-3 py-2 rounded border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface-variant hover:bg-light-surface-container-low font-label text-label-md">Reset</a>
      @endif
    </div>
  </div>
</form>

@if ($errors->any())
  <div role="alert" class="flex items-start gap-2.5 p-3 rounded bg-light-error-container text-light-on-error-container border border-light-error/20">
    <span class="material-symbols-outlined text-[18px] mt-0.5 shrink-0" aria-hidden="true">error</span>
    <span class="font-body text-body-sm">{{ $errors->first() }}</span>
  </div>
@endif

<!-- Logs Table -->
<div class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md shadow-sm overflow-x-auto">
  <table class="w-full text-left border-collapse min-w-[920px]">
    <thead>
      <tr class="border-b border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container-low/60 dark:bg-dark-surface-container-low/60">
        <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Activity ID</th>
        <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">External User ID</th>
        <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Event</th>
        <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Description</th>
        <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Project</th>
        <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Timestamp</th>
        <th class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-right">Action</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-light-outline-variant dark:divide-dark-outline-variant">
      @forelse ($activities as $activity)
        <tr class="hover:bg-light-surface-container-low/50 dark:hover:bg-dark-surface-container-low/50">
          <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface dark:text-dark-on-surface tabular-nums">act_{{ $activity->id }}</td>
          <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface-variant">{{ $activity->external_user_id }}</td>
          <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-sm bg-light-primary-subtle text-light-on-primary-subtle font-mono text-mono-sm">{{ $activity->event }}</span></td>
          <td class="px-4 py-3 font-body text-body-sm text-light-on-surface dark:text-dark-on-surface">{{ $activity->description ?? '—' }}</td>
          <td class="px-4 py-3 font-body text-body-sm text-light-on-surface dark:text-dark-on-surface">{{ $activity->project?->name ?? '—' }}</td>
          <td class="px-4 py-3 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $activity->created_at?->format('Y-m-d H:i:s') }}</td>
          <td class="px-4 py-3 text-right">
            <button type="button"
              data-act-id="act_{{ $activity->id }}"
              data-act-time="{{ $activity->created_at?->format('Y-m-d H:i:s') }} UTC"
              data-act-ip="{{ $activity->ip_address ?? '—' }}"
              data-act-ua="{{ $activity->user_agent ?? '—' }}"
              data-act-meta="{{ json_encode($activity->metadata ?? new stdClass(), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}"
              class="open-drawer-btn px-2.5 py-1 rounded text-light-primary hover:bg-light-primary-subtle font-label text-label-md">View Details</button>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="7" class="px-4 py-10 text-center font-body text-body-sm text-light-on-surface-variant">
            No activity logs match your filters.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

@if ($activities->hasPages())
  <div class="pt-2">
    {{ $activities->links() }}
  </div>
@endif

<!-- Activity Detail Drawer -->
<div id="detail-drawer" hidden role="dialog" aria-modal="true" aria-labelledby="drawer-title" class="fixed inset-0 z-50 flex justify-end bg-light-on-surface/40">
  <div class="w-full max-w-lg bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border-l border-light-outline-variant dark:border-dark-outline-variant min-h-screen p-6 flex flex-col gap-6 shadow-xl overflow-y-auto">
    <header class="flex items-center justify-between gap-4 pb-4 border-b border-light-outline-variant dark:border-dark-outline-variant">
      <div>
        <span id="drawer-act-id" class="font-mono text-mono-sm text-light-on-surface-variant">act_0</span>
        <h2 id="drawer-title" class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Activity Details</h2>
      </div>
      <button id="close-drawer" type="button" aria-label="Close drawer" class="inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant hover:bg-light-surface-container-low">
        <span class="material-symbols-outlined text-[20px]">close</span>
      </button>
    </header>

    <dl class="grid grid-cols-1 gap-4">
      <div class="flex flex-col gap-1">
        <dt class="font-label text-label-md text-light-on-surface-variant">Timestamp</dt>
        <dd id="drawer-time" class="font-mono text-mono-md text-light-on-surface dark:text-dark-on-surface">—</dd>
      </div>
      <div class="flex flex-col gap-1">
        <dt class="font-label text-label-md text-light-on-surface-variant">IP Address</dt>
        <dd id="drawer-ip" class="font-mono text-mono-md text-light-on-surface dark:text-dark-on-surface">—</dd>
      </div>
      <div class="flex flex-col gap-1">
        <dt class="font-label text-label-md text-light-on-surface-variant">User Agent</dt>
        <dd id="drawer-ua" class="font-mono text-mono-sm text-light-on-surface-variant break-all">—</dd>
      </div>
    </dl>

    <div class="flex flex-col gap-2">
      <span class="font-label text-label-md text-light-on-surface-variant">Metadata Payload</span>
      <pre class="p-4 rounded-md bg-code-surface text-on-code-surface font-mono text-mono-sm overflow-x-auto"><code id="drawer-meta">{}</code></pre>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  (function () {
    const drawer = document.getElementById('detail-drawer');
    const actId = document.getElementById('drawer-act-id');
    const actTime = document.getElementById('drawer-time');
    const actIp = document.getElementById('drawer-ip');
    const actUa = document.getElementById('drawer-ua');
    const actMeta = document.getElementById('drawer-meta');

    document.querySelectorAll('.open-drawer-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        actId.textContent = btn.dataset.actId;
        actTime.textContent = btn.dataset.actTime;
        actIp.textContent = btn.dataset.actIp;
        actUa.textContent = btn.dataset.actUa;
        actMeta.textContent = btn.dataset.actMeta;
        drawer.hidden = false;
      });
    });
    document.getElementById('close-drawer').addEventListener('click', () => { drawer.hidden = true; });
  })();
</script>
@endpush
