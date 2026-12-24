@extends('layouts.app')

@section('title', 'API Documentation')
@section('breadcrumb', 'API Documentation')
@section('header_title', 'How LogBuddy Works')

@section('header_actions')
  <a href="{{ route('api-keys.index') }}" class="inline-flex items-center gap-2 px-3.5 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-md shadow-sm">
    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">key</span>
    <span>Get API Keys</span>
  </a>
@endsection

@section('content')
<div class="max-w-5xl w-full mx-auto flex flex-col gap-8">
  <!-- Plain-English Intro -->
  <section class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-6 shadow-sm flex flex-col gap-2">
    <h2 class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Simple Guide to Connecting Your Website</h2>
    <p class="font-body text-body-md text-light-on-surface-variant">
      LogBuddy lets your website record important user actions—like logins, purchases, and profile updates—and view them anytime from your dashboard. You only need your connection address and an API key.
    </p>
  </section>

  <!-- Connection Address & Keys -->
  <section class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-3">
      <div class="flex items-center gap-2.5 text-light-primary">
        <span class="w-9 h-9 rounded bg-light-primary-subtle flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">public</span>
        </span>
        <div>
          <h3 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">1. Your Connection Address</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant">Where your website sends and reads activity</p>
        </div>
      </div>
      <div class="flex items-center justify-between gap-2 p-3 rounded bg-light-surface-container-low dark:bg-dark-surface-container-low border border-light-outline-variant dark:border-dark-outline-variant">
        <span id="base-url-text" class="font-body text-body-sm font-medium text-light-on-surface dark:text-dark-on-surface truncate">{{ url('/api/v1') }}</span>
        <button type="button" id="copy-url-btn" class="px-3 py-1 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container border border-light-outline-variant font-label text-label-sm text-light-on-surface dark:text-dark-on-surface hover:bg-light-surface-container shrink-0">Copy</button>
      </div>
    </div>

    <div class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-5 shadow-sm flex flex-col gap-3">
      <div class="flex items-center gap-2.5 text-light-primary">
        <span class="w-9 h-9 rounded bg-light-primary-subtle flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">key</span>
        </span>
        <div>
          <h3 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">2. Two Simple Key Types</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant">Keep sending and viewing separate for safety</p>
        </div>
      </div>
      <div class="grid grid-cols-2 gap-2.5">
        <div class="p-3 rounded bg-success-container/60 border border-success/20">
          <span class="font-label text-label-md text-on-success-container block">Write Key</span>
          <span class="font-body text-body-sm text-light-on-surface-variant">Used to send new events</span>
        </div>
        <div class="p-3 rounded bg-info-container/60 border border-info/20">
          <span class="font-label text-label-md text-on-info-container block">Read Key</span>
          <span class="font-body text-body-sm text-light-on-surface-variant">Used to view saved events</span>
        </div>
      </div>
    </div>
  </section>

  <!-- What Information Gets Saved -->
  <section class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-6 shadow-sm flex flex-col gap-4">
    <div>
      <h2 class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">What Information You Can Send</h2>
      <p class="font-body text-body-sm text-light-on-surface-variant">Every time an action happens on your website, LogBuddy records these simple details:</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div class="p-4 rounded bg-light-surface-container-low/60 dark:bg-dark-surface-container-low/60 border border-light-outline-variant dark:border-dark-outline-variant flex flex-col gap-1.5">
        <div class="flex items-center justify-between">
          <span class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">User ID</span>
          <span class="px-2 py-0.5 rounded-full bg-light-error-container text-light-on-error-container font-label text-label-sm">Required</span>
        </div>
        <p class="font-body text-body-sm text-light-on-surface-variant">Which user performed the action on your website (for example: User 102).</p>
      </div>

      <div class="p-4 rounded bg-light-surface-container-low/60 dark:bg-dark-surface-container-low/60 border border-light-outline-variant dark:border-dark-outline-variant flex flex-col gap-1.5">
        <div class="flex items-center justify-between">
          <span class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Action Name</span>
          <span class="px-2 py-0.5 rounded-full bg-light-error-container text-light-on-error-container font-label text-label-sm">Required</span>
        </div>
        <p class="font-body text-body-sm text-light-on-surface-variant">A short label for what happened (for example: Login, Order Paid, or Profile Updated).</p>
      </div>

      <div class="p-4 rounded bg-light-surface-container-low/60 dark:bg-dark-surface-container-low/60 border border-light-outline-variant dark:border-dark-outline-variant flex flex-col gap-1.5">
        <div class="flex items-center justify-between">
          <span class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Description</span>
          <span class="px-2 py-0.5 rounded-full bg-light-surface-container text-light-on-surface-variant font-label text-label-sm">Optional</span>
        </div>
        <p class="font-body text-body-sm text-light-on-surface-variant">A plain-English summary of the event (for example: "Customer paid $49 for Pro Plan").</p>
      </div>

      <div class="p-4 rounded bg-light-surface-container-low/60 dark:bg-dark-surface-container-low/60 border border-light-outline-variant dark:border-dark-outline-variant flex flex-col gap-1.5">
        <div class="flex items-center justify-between">
          <span class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Extra Details</span>
          <span class="px-2 py-0.5 rounded-full bg-light-surface-container text-light-on-surface-variant font-label text-label-sm">Optional</span>
        </div>
        <p class="font-body text-body-sm text-light-on-surface-variant">Any helpful background details you want to save, such as plan name, amount, or device.</p>
      </div>
    </div>
  </section>

  <!-- Available Actions -->
  <section class="flex flex-col gap-4">
    <h2 class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">What You Can Do</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <article class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-5 shadow-sm flex items-start gap-3.5">
        <span class="w-10 h-10 rounded bg-success-container text-on-success-container flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add_circle</span>
        </span>
        <div>
          <h3 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Record a User Action</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Send a new user activity to your project using a Write Key so it appears instantly in Activity Logs.</p>
        </div>
      </article>

      <article class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-5 shadow-sm flex items-start gap-3.5">
        <span class="w-10 h-10 rounded bg-info-container text-on-info-container flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">folder</span>
        </span>
        <div>
          <h3 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">See Your Projects</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant mt-1">View all websites and apps connected to your LogBuddy account along with their status.</p>
        </div>
      </article>

      <article class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-5 shadow-sm flex items-start gap-3.5">
        <span class="w-10 h-10 rounded bg-warning-container text-on-warning-container flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">edit</span>
        </span>
        <div>
          <h3 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Update a Project</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Change a project's name, website address, or active status whenever your site changes.</p>
        </div>
      </article>

      <article class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-5 shadow-sm flex items-start gap-3.5">
        <span class="w-10 h-10 rounded bg-light-error-container text-light-on-error-container flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">block</span>
        </span>
        <div>
          <h3 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Disable an API Key</h3>
          <p class="font-body text-body-sm text-light-on-surface-variant mt-1">Turn off an API key at any time if it is no longer needed or if you want to replace it.</p>
        </div>
      </article>
    </div>
  </section>
</div>
@endsection

@push('scripts')
<script>
  (function () {
    const btn = document.getElementById('copy-url-btn');
    const urlText = document.getElementById('base-url-text');
    if (btn && urlText) {
      btn.addEventListener('click', () => {
        if (navigator.clipboard) navigator.clipboard.writeText(urlText.textContent.trim()).catch(() => {});
        if (window.showToast) window.showToast('Connection address copied');
      });
    }
  })();
</script>
@endpush
