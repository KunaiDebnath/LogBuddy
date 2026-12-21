@extends('layouts.guest')

@section('title', 'Sign in')
@section('subtitle', 'Activity Tracking & API Management')

@section('content')
<section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg shadow-sm p-6 sm:p-8 flex flex-col gap-6">
  <header class="flex flex-col gap-1">
    <h1 class="font-headline text-headline-lg text-light-on-surface">Sign in to your account</h1>
    <p class="font-body text-body-sm text-light-on-surface-variant">Enter your workspace credentials to access projects and API keys.</p>
  </header>

  @if ($errors->any())
    <div role="alert" class="flex items-start gap-2.5 p-3 rounded bg-light-error-container text-light-on-error-container border border-light-error/20">
      <span class="material-symbols-outlined text-[18px] mt-0.5 shrink-0" aria-hidden="true">error</span>
      <span class="font-body text-body-sm">{{ $errors->first() }}</span>
    </div>
  @endif

  <form method="POST" action="{{ route('login.attempt') }}" class="flex flex-col gap-4">
    @csrf

    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-md text-light-on-surface">Work email</span>
      <div class="relative flex items-center">
        <span class="material-symbols-outlined text-[18px] text-light-outline absolute left-3.5 pointer-events-none" aria-hidden="true">mail</span>
        <input id="login-email" name="email" type="email" value="{{ old('email') }}" placeholder="alex@acme.dev" inputmode="email" required autofocus
          class="w-full pl-10 pr-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface placeholder:text-light-outline font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none transition-colors duration-state-change">
      </div>
    </label>

    <div class="flex flex-col gap-1.5">
      <div class="flex items-center justify-between gap-2">
        <label for="login-password" class="font-label text-label-md text-light-on-surface">Password</label>
        <a href="{{ route('password.request') }}" class="font-label text-label-md text-light-primary hover:underline">Forgot password?</a>
      </div>
      <div class="relative flex items-center">
        <span class="material-symbols-outlined text-[18px] text-light-outline absolute left-3.5 pointer-events-none" aria-hidden="true">lock</span>
        <input id="login-password" name="password" type="password" placeholder="Enter your password" autocomplete="current-password" required
          class="w-full pl-10 pr-10 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface placeholder:text-light-outline font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none transition-colors duration-state-change">
        <button type="button" id="toggle-password" aria-label="Show password" class="absolute right-2.5 p-1 rounded text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change">
          <span id="toggle-password-icon" class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
        </button>
      </div>
    </div>

    <label class="inline-flex items-center gap-2 cursor-pointer select-none">
      <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }} class="w-4 h-4 rounded-sm border-light-outline-variant text-light-primary focus:ring-light-primary/20">
      <span class="font-body text-body-sm text-light-on-surface-variant">Keep me signed in for 30 days</span>
    </label>

    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg shadow-sm hover:bg-light-primary-container active:scale-[0.99] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change ease-state-change">
      <span>Sign In</span>
      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
    </button>
  </form>

  <div class="pt-4 border-t border-light-outline-variant text-center">
    <p class="font-body text-body-sm text-light-on-surface-variant">
      New to ActivityFlow?
      <a href="{{ route('register') }}" class="font-label text-label-lg text-light-primary hover:underline ml-1">Create an account</a>
    </p>
  </div>
</section>
@endsection

@section('footer')
  <p class="font-label text-label-md text-light-on-surface-variant">Protected by Laravel Sanctum &amp; TLS 1.3 encryption</p>
@endsection

@push('scripts')
<script>
  (function () {
    const toggleBtn = document.getElementById('toggle-password');
    const pwdInput = document.getElementById('login-password');
    const toggleIcon = document.getElementById('toggle-password-icon');
    if (toggleBtn && pwdInput && toggleIcon) {
      toggleBtn.addEventListener('click', () => {
        const isPwd = pwdInput.type === 'password';
        pwdInput.type = isPwd ? 'text' : 'password';
        toggleIcon.textContent = isPwd ? 'visibility_off' : 'visibility';
        toggleBtn.setAttribute('aria-label', isPwd ? 'Hide password' : 'Show password');
      });
    }
  })();
</script>
@endpush
