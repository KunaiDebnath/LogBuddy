@php
  $user = auth()->user();
  $initials = collect(explode(' ', trim($user->name ?? 'User')))
      ->filter()
      ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
      ->take(2)
      ->implode('') ?: 'U';

  $navItems = [
      ['route' => 'dashboard', 'match' => 'dashboard', 'icon' => 'dashboard', 'label' => 'Overview'],
      ['route' => 'projects.index', 'match' => 'projects.*', 'icon' => 'folder', 'label' => 'Projects'],
      ['route' => 'api-keys.index', 'match' => 'api-keys.*', 'icon' => 'key', 'label' => 'API Keys'],
      ['route' => 'activity-logs.index', 'match' => 'activity-logs.*', 'icon' => 'receipt_long', 'label' => 'Activity Logs'],
      ['route' => 'analytics.index', 'match' => 'analytics.*', 'icon' => 'monitoring', 'label' => 'Analytics'],
      ['route' => 'api-docs.index', 'match' => 'api-docs.*', 'icon' => 'menu_book', 'label' => 'API Documentation'],
      ['route' => 'settings.index', 'match' => 'settings.*', 'icon' => 'settings', 'label' => 'Settings'],
  ];
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  @include('partials.tailwind-head')
</head>
<body class="bg-light-surface text-light-on-surface dark:bg-dark-surface dark:text-dark-on-surface font-body antialiased">
  <div class="min-h-screen flex bg-light-surface dark:bg-dark-surface">
    <!-- Mobile Drawer Backdrop -->
    <div id="mobile-backdrop" hidden class="fixed inset-0 bg-light-on-surface/40 z-30 lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="app-sidebar" class="fixed inset-y-0 left-0 z-40 w-60 bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border-r border-light-outline-variant dark:border-dark-outline-variant flex flex-col justify-between transition-transform duration-surface-enter ease-surface-enter -translate-x-full lg:translate-x-0 lg:static lg:min-h-screen shrink-0">
      <div class="flex flex-col gap-6 p-4">
        <!-- Brand -->
        <div class="flex items-center justify-between gap-2 px-2">
          <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 min-w-0">
            <span class="w-8 h-8 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">bolt</span>
            </span>
            <span class="sidebar-label font-title text-title-md text-light-on-surface dark:text-dark-on-surface truncate">ActivityFlow</span>
          </a>
          <button id="sidebar-collapse-btn" type="button" aria-label="Toggle sidebar" class="hidden lg:inline-flex items-center justify-center w-7 h-7 rounded text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low hover:text-light-on-surface transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">dock_to_left</span>
          </button>
        </div>

        <!-- Primary Nav -->
        <nav aria-label="Primary" class="flex flex-col gap-1">
          @foreach ($navItems as $item)
            @php $isActive = request()->routeIs($item['match']); @endphp
            <a href="{{ route($item['route']) }}"
               @if($isActive) aria-current="page" @endif
               class="flex items-center gap-3 px-3 py-2 rounded font-label text-label-lg transition-colors duration-state-change {{ $isActive ? 'bg-light-primary-subtle text-light-on-primary-subtle dark:bg-dark-primary-subtle dark:text-dark-on-primary-subtle' : 'text-light-on-surface-variant dark:text-dark-on-surface-variant hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low hover:text-light-on-surface dark:hover:text-dark-on-surface' }}">
              <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">{{ $item['icon'] }}</span>
              <span class="sidebar-label">{{ $item['label'] }}</span>
            </a>
          @endforeach
        </nav>
      </div>

      <!-- User Profile Footer -->
      <div class="p-4 border-t border-light-outline-variant dark:border-dark-outline-variant">
        <a href="{{ route('settings.index') }}" class="flex items-center gap-3 p-2 rounded hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low transition-colors duration-state-change">
          <span class="w-8 h-8 rounded-full bg-light-primary-subtle text-light-on-primary-subtle dark:bg-dark-primary-subtle dark:text-dark-on-primary-subtle font-label text-label-md flex items-center justify-center shrink-0">{{ $initials }}</span>
          <div class="sidebar-label min-w-0 flex-1">
            <p class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface truncate">{{ $user->name }}</p>
            <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant truncate">{{ $user->email }}</p>
          </div>
        </a>
      </div>
    </aside>

    <!-- Main Column -->
    <div class="flex-1 flex flex-col min-w-0">
      <!-- Top Header -->
      <header class="sticky top-0 z-20 h-16 bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border-b border-light-outline-variant dark:border-dark-outline-variant px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3 min-w-0">
          @hasSection('header_left')
            @yield('header_left')
          @else
            <button id="mobile-menu-btn" type="button" aria-label="Open navigation" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded text-light-on-surface-variant hover:bg-light-surface-container-low">
              <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu</span>
            </button>
            <div class="flex flex-col min-w-0">
              <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-light-on-surface-variant dark:text-dark-on-surface-variant">
                <span class="font-label text-label-md">Workspace</span>
                <span class="material-symbols-outlined text-[14px]" aria-hidden="true">chevron_right</span>
                <span class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">@yield('breadcrumb', 'Overview')</span>
              </nav>
              <h1 class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface truncate">@yield('header_title', 'Dashboard Overview')</h1>
            </div>
          @endif
        </div>

        <div class="flex items-center gap-2 sm:gap-3">
          @hasSection('header_actions')
            @yield('header_actions')
          @else
            <a href="{{ route('activity-logs.index') }}" aria-label="Quick search" class="inline-flex items-center gap-2 px-3 py-1.5 rounded bg-light-surface-container-low dark:bg-dark-surface-container-low border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface-variant dark:text-dark-on-surface-variant hover:text-light-on-surface font-label text-label-md transition-colors duration-state-change">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">search</span>
              <span class="hidden sm:inline">Search</span>
              <kbd class="hidden md:inline font-mono text-mono-sm px-1.5 py-0.5 rounded-sm bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant">⌘K</kbd>
            </a>

            <div class="relative">
              <button id="profile-menu-btn" type="button" aria-expanded="false" class="inline-flex items-center gap-2 p-1 rounded-full hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low transition-colors duration-state-change">
                <span class="w-8 h-8 rounded-full bg-light-primary text-light-on-primary font-label text-label-md flex items-center justify-center">{{ $initials }}</span>
              </button>
              <div id="profile-dropdown" hidden class="absolute right-0 mt-2 w-48 bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md shadow-md py-1 z-30">
                <a href="{{ route('settings.index') }}" class="block px-4 py-2 font-body text-body-sm text-light-on-surface dark:text-dark-on-surface hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low">Profile &amp; Settings</a>
                <a href="{{ route('api-keys.index') }}" class="block px-4 py-2 font-body text-body-sm text-light-on-surface dark:text-dark-on-surface hover:bg-light-surface-container-low dark:hover:bg-dark-surface-container-low">API Keys</a>
                <div class="my-1 border-t border-light-outline-variant dark:border-dark-outline-variant"></div>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="w-full text-left block px-4 py-2 font-body text-body-sm text-light-error hover:bg-light-error-container/40">Sign out</button>
                </form>
              </div>
            </div>
          @endif
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-[1440px] w-full mx-auto flex flex-col gap-6 animate-enter">
        @yield('content')
      </main>
    </div>
  </div>

  <!-- Toast Notification -->
  <div id="toast" @if(!session('toast')) hidden @endif role="status" class="fixed bottom-6 right-6 z-50 flex items-center gap-2.5 px-4 py-3 rounded-md bg-light-inverse-surface text-light-inverse-on-surface shadow-lg">
    <span class="material-symbols-outlined text-[18px] text-success-container" aria-hidden="true">check_circle</span>
    <span id="toast-msg" class="font-label text-label-md">{{ session('toast') }}</span>
  </div>

  <script>
    (function () {
      const sidebar = document.getElementById('app-sidebar');
      const backdrop = document.getElementById('mobile-backdrop');
      const mobileBtn = document.getElementById('mobile-menu-btn');
      const collapseBtn = document.getElementById('sidebar-collapse-btn');
      const profileBtn = document.getElementById('profile-menu-btn');
      const profileDropdown = document.getElementById('profile-dropdown');
      const toast = document.getElementById('toast');
      const toastMsg = document.getElementById('toast-msg');

      window.showToast = function (msg) {
        if (!toast || !toastMsg) return;
        toastMsg.textContent = msg;
        toast.hidden = false;
        setTimeout(() => { toast.hidden = true; }, 3000);
      };

      if (toast && !toast.hidden) {
        setTimeout(() => { toast.hidden = true; }, 3000);
      }

      if (mobileBtn) {
        mobileBtn.addEventListener('click', () => {
          sidebar.classList.remove('-translate-x-full');
          backdrop.hidden = false;
        });
      }
      if (backdrop) {
        backdrop.addEventListener('click', () => {
          sidebar.classList.add('-translate-x-full');
          backdrop.hidden = true;
        });
      }
      if (collapseBtn) {
        collapseBtn.addEventListener('click', () => {
          const isCollapsed = sidebar.classList.toggle('w-[72px]');
          sidebar.classList.toggle('w-60', !isCollapsed);
          document.querySelectorAll('.sidebar-label').forEach((el) => {
            el.hidden = isCollapsed;
          });
        });
      }
      if (profileBtn && profileDropdown) {
        profileBtn.addEventListener('click', (e) => {
          e.stopPropagation();
          const open = profileDropdown.hidden;
          profileDropdown.hidden = !open;
          profileBtn.setAttribute('aria-expanded', String(open));
        });
        document.addEventListener('click', () => {
          profileDropdown.hidden = true;
          profileBtn.setAttribute('aria-expanded', 'false');
        });
      }
      document.addEventListener('keydown', (e) => {
        if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') {
          e.preventDefault();
          window.location.href = '{{ route('activity-logs.index') }}';
        }
      });
    })();
  </script>
  @stack('scripts')
</body>
</html>
