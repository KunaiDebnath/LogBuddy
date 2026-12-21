@extends('layouts.guest')

@section('title', 'Reset Password')

@section('content')
<section class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg shadow-sm p-6 sm:p-8 flex flex-col gap-6">
  <header class="flex flex-col gap-1">
    <h1 class="font-headline text-headline-lg text-light-on-surface">Reset your password</h1>
    <p class="font-body text-body-sm text-light-on-surface-variant">Enter the email associated with your account and we will send a password reset link.</p>
  </header>

  @if (session('reset_sent_email'))
    <div class="flex items-start gap-3 p-4 rounded-md bg-success-container text-on-success-container">
      <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
      <div class="flex flex-col gap-1">
        <span class="font-label text-label-lg">Reset link dispatched</span>
        <span class="font-body text-body-sm">If an account exists for <strong>{{ session('reset_sent_email') }}</strong>, you will receive an email within a few minutes.</span>
      </div>
    </div>
  @endif

  @if ($errors->any())
    <div role="alert" class="flex items-start gap-2.5 p-3 rounded bg-light-error-container text-light-on-error-container border border-light-error/20">
      <span class="material-symbols-outlined text-[18px] mt-0.5 shrink-0" aria-hidden="true">error</span>
      <span class="font-body text-body-sm">{{ $errors->first() }}</span>
    </div>
  @endif

  <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-4">
    @csrf
    <label class="flex flex-col gap-1.5">
      <span class="font-label text-label-md text-light-on-surface">Work email</span>
      <div class="relative flex items-center">
        <span class="material-symbols-outlined text-[18px] text-light-outline absolute left-3.5 pointer-events-none" aria-hidden="true">mail</span>
        <input id="forgot-email" name="email" type="email" value="{{ old('email') }}" placeholder="alex@acme.dev" inputmode="email" required autofocus
          class="w-full pl-10 pr-3.5 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface placeholder:text-light-outline font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none transition-colors duration-state-change">
      </div>
    </label>

    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-light-primary text-light-on-primary font-label text-label-lg shadow-sm hover:bg-light-primary-container active:scale-[0.99] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change ease-state-change">
      <span>Send Reset Link</span>
    </button>
  </form>

  <div class="pt-4 border-t border-light-outline-variant text-center">
    <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change">
      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
      <span>Back to sign in</span>
    </a>
  </div>
</section>
@endsection
