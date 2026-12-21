<!DOCTYPE html>
<html lang="en">
<head>
  @include('partials.tailwind-head')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <main class="min-h-screen flex flex-col justify-center items-center px-4 py-12 bg-gradient-to-br from-light-surface via-light-primary-subtle/40 to-light-surface-container-low">
    <div class="w-full max-w-md animate-enter flex flex-col gap-6">
      <div class="flex flex-col items-center gap-2 text-center">
        <a href="{{ route('login') }}" class="inline-flex items-center gap-2.5 group">
          <span class="w-10 h-10 rounded-md bg-light-primary text-light-on-primary flex items-center justify-center shadow-sm">
            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">bolt</span>
          </span>
          <span class="font-headline text-headline-md text-light-on-surface tracking-tight">ActivityFlow</span>
        </a>
        @hasSection('subtitle')
          <p class="font-body text-body-sm text-light-on-surface-variant">@yield('subtitle')</p>
        @endif
      </div>

      @yield('content')

      @hasSection('footer')
        <footer class="text-center">
          @yield('footer')
        </footer>
      @endif
    </div>
  </main>

  @stack('scripts')
</body>
</html>
