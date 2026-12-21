@extends('layouts.app')

@section('title', 'Settings')
@section('breadcrumb', 'Settings')
@section('header_title', 'Account Settings')

@section('header_actions')
  <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="inline-flex items-center gap-2 px-3 py-1.5 rounded border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface hover:bg-light-surface-container-low font-label text-label-md">
      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
      <span>Sign Out</span>
    </button>
  </form>
@endsection

@section('content')
@php
  $user = auth()->user();
  $initials = collect(explode(' ', trim($user->name ?? 'User')))
      ->filter()
      ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
      ->take(2)
      ->implode('') ?: 'U';
@endphp

<div class="max-w-4xl w-full mx-auto flex flex-col gap-6">
  @if ($errors->any())
    <div role="alert" class="flex items-start gap-2.5 p-3 rounded bg-light-error-container text-light-on-error-container border border-light-error/20">
      <span class="material-symbols-outlined text-[18px] mt-0.5 shrink-0" aria-hidden="true">error</span>
      <span class="font-body text-body-sm">{{ $errors->first() }}</span>
    </div>
  @endif

  <!-- Profile Information -->
  <section class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-6 shadow-sm flex flex-col gap-5">
    <header class="flex items-center gap-4">
      <span class="w-12 h-12 rounded-full bg-light-primary text-light-on-primary font-headline text-headline-md flex items-center justify-center">{{ $initials }}</span>
      <div>
        <h2 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Profile Information</h2>
        <p class="font-body text-body-sm text-light-on-surface-variant">Update your name and developer workspace email.</p>
      </div>
    </header>
    <form method="POST" action="{{ route('settings.profile') }}" class="flex flex-col gap-4">
      @csrf
      @method('PUT')
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Full name</span>
          <input name="name" type="text" value="{{ old('name', $user->name) }}" required
            class="px-3.5 py-2 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-body text-body-md focus:border-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Work email</span>
          <input name="email" type="email" value="{{ old('email', $user->email) }}" required
            class="px-3.5 py-2 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-body text-body-md focus:border-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
        </label>
      </div>
      <div class="flex justify-end">
        <button type="submit" class="px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-lg">Save Profile</button>
      </div>
    </form>
  </section>

  <!-- Password Settings -->
  <section class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-6 shadow-sm flex flex-col gap-5">
    <header>
      <h2 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Password &amp; Security</h2>
      <p class="font-body text-body-sm text-light-on-surface-variant">Rotate your account password periodically to keep API access secure.</p>
    </header>
    <form method="POST" action="{{ route('settings.password') }}" class="flex flex-col gap-4">
      @csrf
      @method('PUT')
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Current password</span>
          <input name="current_password" type="password" placeholder="••••••••••••" required
            class="px-3.5 py-2 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-body text-body-md focus:border-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
        </label>
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">New password</span>
          <input name="password" type="password" placeholder="Minimum 8 characters" minlength="8" required
            class="px-3.5 py-2 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-body text-body-md focus:border-light-primary focus:outline-none focus-visible:ring-2 focus-visible:ring-light-primary">
        </label>
      </div>
      <div class="flex justify-end">
        <button type="submit" class="px-4 py-2 rounded border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface hover:bg-light-surface-container-low font-label text-label-lg">Update Password</button>
      </div>
    </form>
  </section>

  <!-- Theme Preference -->
  <section class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-6 shadow-sm flex flex-wrap items-center justify-between gap-4">
    <div>
      <h2 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Theme Preference</h2>
      <p class="font-body text-body-sm text-light-on-surface-variant">Choose how ActivityFlow appears across your browser.</p>
    </div>
    <select id="theme-select" aria-label="Theme preference" class="px-3.5 py-2 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-label text-label-md">
      <option value="light">Light (Default)</option>
      <option value="dark">Dark</option>
      <option value="system">System</option>
    </select>
  </section>

  <!-- Account Management -->
  <section class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-error/30 rounded-md p-6 shadow-sm flex flex-wrap items-center justify-between gap-4">
    <div>
      <h2 class="font-title text-title-md text-light-error">Danger Zone</h2>
      <p class="font-body text-body-sm text-light-on-surface-variant">Permanently delete this account and revoke all associated API keys.</p>
    </div>
    <form method="POST" action="{{ route('settings.account') }}" onsubmit="return confirm('Are you sure you want to permanently delete your account?');">
      @csrf
      @method('DELETE')
      <button type="submit" class="px-4 py-2 rounded bg-light-error text-light-on-error hover:opacity-90 font-label text-label-lg">Delete Account</button>
    </form>
  </section>
</div>
@endsection

@push('scripts')
<script>
  (function () {
    const select = document.getElementById('theme-select');
    if (!select) return;
    const saved = localStorage.getItem('activityflow-theme') || 'light';
    select.value = saved;
    select.addEventListener('change', () => {
      const val = select.value;
      localStorage.setItem('activityflow-theme', val);
      const isDark = val === 'dark' || (val === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
      document.documentElement.classList.toggle('dark', isDark);
      if (window.showToast) window.showToast('Theme preference saved');
    });
  })();
</script>
@endpush
