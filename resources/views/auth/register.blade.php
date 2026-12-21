@extends('layouts.guest')

@section('title', 'Create Account')
@section('subtitle', 'Start tracking application events in minutes')

@section('content')
<section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg shadow-sm p-6 sm:p-8 flex flex-col gap-6">
  <header class="flex flex-col gap-1">
    <h1 class="font-headline text-headline-lg text-light-on-surface">Create your workspace</h1>
    <p class="font-body text-body-sm text-light-on-surface-variant">Set up your developer account to generate API keys and monitor logs.</p>
  </header>

  @if ($errors->any())
    <div role="alert" class="flex items-start gap-2.5 p-3 rounded bg-light-error-container text-light-on-error-container border border-light-error/20">
      <span class="material-symbols-outlined text-[18px] mt-0.5 shrink-0" aria-hidden="true">error</span>
      <span class="font-body text-body-sm">{{ $errors->first() }}</span>
    </div>
  @endif

  <form method="POST" action="{{ route('register.store') }}" class="flex flex-col gap-4">
    @csrf

    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-md text-light-on-surface">Full name</span>
      <div class="relative flex items-center">
        <span class="material-symbols-outlined text-[18px] text-light-outline absolute left-3.5 pointer-events-none" aria-hidden="true">person</span>
        <input id="reg-name" name="name" type="text" value="{{ old('name') }}" placeholder="Alex Rivera" required autofocus
          class="w-full pl-10 pr-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface placeholder:text-light-outline font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none transition-colors duration-state-change">
      </div>
    </label>

    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-md text-light-on-surface">Work email</span>
      <div class="relative flex items-center">
        <span class="material-symbols-outlined text-[18px] text-light-outline absolute left-3.5 pointer-events-none" aria-hidden="true">mail</span>
        <input id="reg-email" name="email" type="email" value="{{ old('email') }}" placeholder="alex@acme.dev" inputmode="email" required
          class="w-full pl-10 pr-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface placeholder:text-light-outline font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none transition-colors duration-state-change">
      </div>
    </label>

    <div class="flex flex-col gap-1.5">
      <label for="reg-password" class="font-label text-label-md text-light-on-surface">Password</label>
      <div class="relative flex items-center">
        <span class="material-symbols-outlined text-[18px] text-light-outline absolute left-3.5 pointer-events-none" aria-hidden="true">lock</span>
        <input id="reg-password" name="password" type="password" placeholder="Minimum 8 characters" autocomplete="new-password" required
          class="w-full pl-10 pr-10 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface placeholder:text-light-outline font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none transition-colors duration-state-change">
        <button type="button" data-toggle-for="reg-password" aria-label="Show password" class="toggle-pwd absolute right-2.5 p-1 rounded text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
        </button>
      </div>
      <span class="font-body text-body-sm text-light-on-surface-variant">Use at least 8 characters with a number or symbol.</span>
    </div>

    <div class="flex flex-col gap-1.5">
      <label for="reg-confirm" class="font-label text-label-md text-light-on-surface">Confirm password</label>
      <div class="relative flex items-center">
        <span class="material-symbols-outlined text-[18px] text-light-outline absolute left-3.5 pointer-events-none" aria-hidden="true">verified_user</span>
        <input id="reg-confirm" name="password_confirmation" type="password" placeholder="Re-enter password" autocomplete="new-password" required
          class="w-full pl-10 pr-10 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface placeholder:text-light-outline font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none transition-colors duration-state-change">
        <button type="button" data-toggle-for="reg-confirm" aria-label="Show password" class="toggle-pwd absolute right-2.5 p-1 rounded text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
        </button>
      </div>
    </div>

    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg shadow-sm hover:bg-light-primary-container active:scale-[0.99] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change ease-state-change">
      <span>Create Account</span>
      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
    </button>
  </form>

  <div class="pt-4 border-t border-light-outline-variant text-center">
    <p class="font-body text-body-sm text-light-on-surface-variant">
      Already have an account?
      <a href="{{ route('login') }}" class="font-label text-label-lg text-light-primary hover:underline ml-1">Sign in</a>
    </p>
  </div>
</section>
@endsection

@push('scripts')
<script>
  document.querySelectorAll('.toggle-pwd').forEach((btn) => {
    btn.addEventListener('click', () => {
      const target = document.getElementById(btn.dataset.toggleFor);
      const icon = btn.querySelector('.material-symbols-outlined');
      const isPwd = target.type === 'password';
      target.type = isPwd ? 'text' : 'password';
      icon.textContent = isPwd ? 'visibility_off' : 'visibility';
    });
  });
</script>
@endpush
