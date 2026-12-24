@extends('layouts.app')

@section('title', 'Quick Start')
@section('breadcrumb', 'Quick Start')
@section('header_title', 'Quick Start Guide')

@section('header_actions')
  <button type="button" id="open-tour-btn" class="inline-flex items-center gap-2 px-3.5 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-md shadow-sm">
    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">play_circle</span>
    <span>Start Guided Tour</span>
  </button>
@endsection

@section('content')
<div class="max-w-5xl w-full mx-auto flex flex-col gap-6">
  <!-- Welcome Banner -->
  <section class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-6 sm:p-8 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
    <div class="flex flex-col gap-2 max-w-2xl">
      <span class="inline-flex items-center gap-1.5 self-start px-2.5 py-0.5 rounded-full bg-light-primary-subtle text-light-on-primary-subtle font-label text-label-sm">
        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">rocket_launch</span>
        <span>3-Minute Setup</span>
      </span>
      <h2 class="font-headline text-headline-lg text-light-on-surface dark:text-dark-on-surface">Get LogBuddy running on your website</h2>
      <p class="font-body text-body-md text-light-on-surface-variant dark:text-dark-on-surface-variant">
        Follow these three simple steps—or launch the interactive page-by-page walkthrough—to start recording user logins, purchases, and updates in real time.
      </p>
    </div>
    <div class="flex flex-wrap items-center gap-3 shrink-0">
      <button type="button" id="banner-tour-btn" class="inline-flex items-center gap-2 px-4 py-2.5 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-lg shadow-sm">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">play_circle</span>
        <span>Launch Walkthrough</span>
      </button>
      <a href="{{ route('api-docs.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded bg-light-surface-container-low dark:bg-dark-surface-container-low border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface hover:bg-light-surface-container font-label text-label-lg">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">menu_book</span>
        <span>How It Works</span>
      </a>
    </div>
  </section>

  <!-- 3-Step Checklist -->
  <section class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <!-- Step 1 -->
    <article class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-6 shadow-sm flex flex-col justify-between gap-5">
      <div class="flex flex-col gap-3">
        <div class="flex items-center justify-between">
          <span class="w-9 h-9 rounded-full {{ $hasProject ? 'bg-success-container text-on-success-container' : 'bg-light-primary text-light-on-primary' }} font-label text-label-md flex items-center justify-center">
            @if ($hasProject)
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check</span>
            @else
              1
            @endif
          </span>
          @if ($hasProject)
            <span class="px-2 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Completed</span>
          @endif
        </div>
        <h3 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">1. Add Your Website</h3>
        <p class="font-body text-body-sm text-light-on-surface-variant">
          Create a project for the website or app you want to track so all its events stay organized in one place.
        </p>
      </div>
      <a href="{{ route('projects.index') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded {{ $hasProject ? 'border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low' : 'bg-light-primary text-light-on-primary hover:bg-light-primary-container' }} font-label text-label-md">
        <span>{{ $hasProject ? 'View Projects' : 'Create First Project' }}</span>
        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
      </a>
    </article>

    <!-- Step 2 -->
    <article class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-6 shadow-sm flex flex-col justify-between gap-5">
      <div class="flex flex-col gap-3">
        <div class="flex items-center justify-between">
          <span class="w-9 h-9 rounded-full {{ $hasApiKey ? 'bg-success-container text-on-success-container' : 'bg-light-primary text-light-on-primary' }} font-label text-label-md flex items-center justify-center">
            @if ($hasApiKey)
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check</span>
            @else
              2
            @endif
          </span>
          @if ($hasApiKey)
            <span class="px-2 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Completed</span>
          @endif
        </div>
        <h3 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">2. Generate an API Key</h3>
        <p class="font-body text-body-sm text-light-on-surface-variant">
          Create a <strong>Write</strong> key to send user actions from your site, or a <strong>Read</strong> key to view logs in your own admin panel.
        </p>
      </div>
      <a href="{{ route('api-keys.index') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded {{ $hasApiKey ? 'border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low' : 'bg-light-primary text-light-on-primary hover:bg-light-primary-container' }} font-label text-label-md">
        <span>{{ $hasApiKey ? 'Manage API Keys' : 'Generate API Key' }}</span>
        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
      </a>
    </article>

    <!-- Step 3 -->
    <article class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-6 shadow-sm flex flex-col justify-between gap-5">
      <div class="flex flex-col gap-3">
        <div class="flex items-center justify-between">
          <span class="w-9 h-9 rounded-full {{ $hasActivity ? 'bg-success-container text-on-success-container' : 'bg-light-primary text-light-on-primary' }} font-label text-label-md flex items-center justify-center">
            @if ($hasActivity)
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check</span>
            @else
              3
            @endif
          </span>
          @if ($hasActivity)
            <span class="px-2 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">Completed</span>
          @endif
        </div>
        <h3 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">3. View Your Activity</h3>
        <p class="font-body text-body-sm text-light-on-surface-variant">
          Once your website starts sending events, every login, order, and update appears immediately in your timeline.
        </p>
      </div>
      <a href="{{ route('activity-logs.index') }}" class="inline-flex items-center justify-center gap-1.5 px-4 py-2 rounded border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low font-label text-label-md">
        <span>View Activity Logs</span>
        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
      </a>
    </article>
  </section>

  <!-- Helpful Tips -->
  <section class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-6 shadow-sm grid grid-cols-1 sm:grid-cols-2 gap-6">
    <div class="flex items-start gap-3">
      <span class="w-9 h-9 rounded bg-light-primary-subtle text-light-primary flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">shield</span>
      </span>
      <div>
        <h3 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Keep Your Keys Safe</h3>
        <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Copy your key right after generating it. You can revoke any key at any time from the API Keys page.</p>
      </div>
    </div>
    <div class="flex items-start gap-3">
      <span class="w-9 h-9 rounded bg-light-primary-subtle text-light-primary flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">monitoring</span>
      </span>
      <div>
        <h3 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Track Trends Over Time</h3>
        <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Visit Overview and Analytics to see daily activity totals, project comparisons, and your most active users.</p>
      </div>
    </div>
  </section>
</div>
@endsection

@push('scripts')
<script>
  (function () {
    document.getElementById('open-tour-btn')?.addEventListener('click', () => {
      if (window.startActiLogsTour) window.startActiLogsTour();
    });
    document.getElementById('banner-tour-btn')?.addEventListener('click', () => {
      if (window.startActiLogsTour) window.startActiLogsTour();
    });
    if (!localStorage.getItem('actilogs-tour-seen') && localStorage.getItem('actilogs-tour-active') !== '1') {
      if (window.startActiLogsTour) window.startActiLogsTour();
    }
  })();
</script>
@endpush
