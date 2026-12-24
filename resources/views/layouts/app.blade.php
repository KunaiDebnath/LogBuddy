@php
  $user = auth()->user();
  $initials = collect(explode(' ', trim($user->name ?? 'User')))
      ->filter()
      ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
      ->take(2)
      ->implode('') ?: 'U';

  $navItems = [
      ['route' => 'quick-start.index', 'match' => 'quick-start.*', 'icon' => 'rocket_launch', 'label' => 'Quick Start'],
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
  <style>
    .tour-spotlight {
      position: relative;
      z-index: 45 !important;
      box-shadow: 0 0 0 4px #4F46E5, 0 0 0 10px rgba(79, 70, 229, 0.22) !important;
      border-radius: 8px;
    }
    @keyframes tourBounce {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-5px); }
    }
    .tour-pointer-bounce {
      animation: tourBounce 1.1s ease-in-out infinite;
    }
  </style>
</head>
<body class="bg-light-surface text-light-on-surface dark:bg-dark-surface dark:text-dark-on-surface font-body antialiased">
  <div class="min-h-screen flex bg-light-surface dark:bg-dark-surface">
    <!-- Mobile Drawer Backdrop -->
    <div id="mobile-backdrop" hidden class="fixed inset-0 bg-light-on-surface/40 z-30 lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="app-sidebar" class="fixed inset-y-0 left-0 z-40 w-60 h-screen bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border-r border-light-outline-variant dark:border-dark-outline-variant flex flex-col justify-between transition-transform duration-surface-enter ease-surface-enter -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen shrink-0">
      <div class="flex-1 min-h-0 overflow-y-auto flex flex-col gap-6 p-4">
        <!-- Brand -->
        <div class="flex items-center justify-between gap-2 px-2">
          <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 min-w-0">
            <span class="w-8 h-8 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
              @include('partials.logo-icon', ['class' => 'w-5 h-5'])
            </span>
            <span class="sidebar-label font-title text-title-md text-light-on-surface dark:text-dark-on-surface truncate">LogBuddy</span>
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
      <div class="p-4 border-t border-light-outline-variant dark:border-dark-outline-variant shrink-0">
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
                <span class="inline-flex items-center gap-1 font-label text-label-md">
                  <span class="w-4 h-4 rounded-sm bg-light-primary text-light-on-primary inline-flex items-center justify-center shrink-0">
                    @include('partials.logo-icon', ['class' => 'w-3 h-3'])
                  </span>
                  <span>LogBuddy</span>
                </span>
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

  <!-- Visual Pointer Tooltip -->
  <div id="gtour-pointer" hidden class="fixed z-50 pointer-events-none flex flex-col items-center gap-1 tour-pointer-bounce">
    <span id="gtour-pointer-label" class="px-3 py-1.5 rounded-full bg-light-primary text-light-on-primary font-label text-label-sm shadow-lg whitespace-nowrap">Click here</span>
    <span id="gtour-pointer-arrow" class="material-symbols-outlined text-[24px] text-light-primary drop-shadow" aria-hidden="true">arrow_downward</span>
  </div>

  <!-- Cross-Page Guided Tour Card -->
  <div id="global-tour-card" hidden role="dialog" aria-labelledby="gtour-title" class="fixed bottom-6 right-6 z-50 w-[calc(100%-3rem)] max-w-md bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border-2 border-light-primary rounded-lg shadow-2xl overflow-hidden animate-enter">
    <div class="h-1.5 w-full bg-light-surface-container-low dark:bg-dark-surface-container-low">
      <div id="gtour-progress" class="h-full bg-light-primary transition-all duration-200" style="width: 16%"></div>
    </div>
    <div class="p-5 flex flex-col gap-3.5">
      <div class="flex items-center justify-between gap-2">
        <span id="gtour-badge" class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-primary-subtle text-light-on-primary-subtle font-label text-label-sm">Step 1 of 6</span>
        <button id="gtour-close" type="button" aria-label="End tour" class="inline-flex items-center justify-center w-7 h-7 rounded text-light-on-surface-variant hover:bg-light-surface-container-low">
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
        </button>
      </div>
      <div class="flex items-start gap-3">
        <span class="w-10 h-10 rounded-md bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
          <span id="gtour-icon" class="material-symbols-outlined text-[20px]" aria-hidden="true">rocket_launch</span>
        </span>
        <div>
          <h2 id="gtour-title" class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Welcome to LogBuddy</h2>
          <p id="gtour-desc" class="font-body text-body-sm text-light-on-surface-variant mt-1"></p>
        </div>
      </div>
      <ul id="gtour-bullets" class="flex flex-col gap-1.5 pl-1"></ul>
      <div class="flex items-center justify-between gap-3 pt-2 border-t border-light-outline-variant dark:border-dark-outline-variant">
        <div id="gtour-dots" class="flex items-center gap-1.5"></div>
        <div class="flex items-center gap-2">
          <button id="gtour-prev" type="button" class="px-3 py-1.5 rounded text-light-on-surface-variant hover:bg-light-surface-container-low font-label text-label-md">Back</button>
          <button id="gtour-next" type="button" class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-md shadow-sm">
            <span id="gtour-next-label">Next Page</span>
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
          </button>
        </div>
      </div>
    </div>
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

      // Cross-page guided walkthrough
      const tourSteps = [
        {
          url: '{{ route('quick-start.index') }}',
          icon: 'rocket_launch',
          title: 'Welcome to LogBuddy',
          desc: 'Let’s walk through each page of your workspace and point out where to click to get things done.',
          bullets: ['Follow each page one by one', 'Exit anytime with the × button'],
          target: '#banner-tour-btn',
          pointerLabel: 'Click here anytime to replay'
        },
        {
          url: '{{ route('projects.index') }}',
          icon: 'folder',
          title: 'Projects — Add Your Website',
          desc: 'Create a project for each website or store you want to track.',
          bullets: ['Click the highlighted "Create Project" button to add a site', 'Click any project name to view its keys and logs'],
          target: '#open-create-modal',
          pointerLabel: 'Click here to add a website'
        },
        {
          url: '{{ route('api-keys.index') }}',
          icon: 'key',
          title: 'API Keys — Write & Read',
          desc: 'Generate a Write Key to send user actions from your site, or a Read Key to view them.',
          bullets: ['Click the highlighted "Generate New API Key" button', 'Copy your key immediately—it appears only once'],
          target: '#open-generate-modal',
          pointerLabel: 'Click here to create a key'
        },
        {
          url: '{{ route('activity-logs.index') }}',
          icon: 'receipt_long',
          title: 'Activity Logs — Live Timeline',
          desc: 'Every user login, order, and update appears here in real time.',
          bullets: ['Use this highlighted filter bar to find any user or action', 'Click "View Details" on any row for full info'],
          target: 'form[aria-label="Log filters"]',
          pointerLabel: 'Filter logs by user, event, or date'
        },
        {
          url: '{{ route('dashboard') }}',
          icon: 'dashboard',
          title: 'Overview — Daily Summary',
          desc: 'See today’s activity totals, volume chart, and recent events at a glance.',
          bullets: ['Click Today, 7 Days, or 30 Days here to change the view', 'Check active projects and API keys below'],
          target: 'div[aria-label="Date range filter"]',
          pointerLabel: 'Switch date range here'
        },
        {
          url: '{{ route('analytics.index') }}',
          icon: 'monitoring',
          title: 'Analytics — Trends & Top Users',
          desc: 'Compare activity across projects and spot your most active users.',
          bullets: ['Change the date range here to compare periods', 'You’re ready to start using LogBuddy!'],
          target: 'select[aria-label="Analytics date range"]',
          pointerLabel: 'Pick a time period here'
        }
      ];

      const gCard = document.getElementById('global-tour-card');
      const gPointer = document.getElementById('gtour-pointer');
      const gPointerLabel = document.getElementById('gtour-pointer-label');
      const gPointerArrow = document.getElementById('gtour-pointer-arrow');
      const gProgress = document.getElementById('gtour-progress');
      const gBadge = document.getElementById('gtour-badge');
      const gIcon = document.getElementById('gtour-icon');
      const gTitle = document.getElementById('gtour-title');
      const gDesc = document.getElementById('gtour-desc');
      const gBullets = document.getElementById('gtour-bullets');
      const gDots = document.getElementById('gtour-dots');
      const gPrev = document.getElementById('gtour-prev');
      const gNext = document.getElementById('gtour-next');
      const gNextLabel = document.getElementById('gtour-next-label');
      const gClose = document.getElementById('gtour-close');

      function clearSpotlight() {
        document.querySelectorAll('.tour-spotlight').forEach((el) => el.classList.remove('tour-spotlight'));
        if (gPointer) gPointer.hidden = true;
      }

      function positionPointer(step) {
        clearSpotlight();
        if (!step.target || !gPointer) return;
        const targetEl = document.querySelector(step.target);
        if (!targetEl) return;

        targetEl.classList.add('tour-spotlight');
        const rect = targetEl.getBoundingClientRect();
        gPointerLabel.textContent = step.pointerLabel || 'Click here';

        const placeAbove = rect.top > 90;
        gPointerArrow.textContent = placeAbove ? 'arrow_downward' : 'arrow_upward';
        gPointer.style.flexDirection = placeAbove ? 'column' : 'column-reverse';
        gPointer.hidden = false;

        const ptrRect = gPointer.getBoundingClientRect();
        const left = Math.min(
          Math.max(12, rect.left + rect.width / 2 - ptrRect.width / 2),
          window.innerWidth - ptrRect.width - 12
        );
        const top = placeAbove ? (rect.top - ptrRect.height - 8) : (rect.bottom + 8);

        gPointer.style.left = left + 'px';
        gPointer.style.top = Math.max(8, top) + 'px';
      }

      function renderGlobalTour(idx) {
        const step = tourSteps[idx];
        if (!step || !gCard) return;
        gProgress.style.width = ((idx + 1) / tourSteps.length) * 100 + '%';
        gBadge.textContent = `Step ${idx + 1} of ${tourSteps.length}`;
        gIcon.textContent = step.icon;
        gTitle.textContent = step.title;
        gDesc.textContent = step.desc;

        gBullets.innerHTML = '';
        step.bullets.forEach((b) => {
          const li = document.createElement('li');
          li.className = 'flex items-start gap-2 text-light-on-surface dark:text-dark-on-surface';
          li.innerHTML = '<span class="material-symbols-outlined text-[16px] text-success shrink-0 mt-0.5" aria-hidden="true">check_circle</span><span class="font-body text-body-sm"></span>';
          li.querySelector('span:last-child').textContent = b;
          gBullets.appendChild(li);
        });

        gDots.innerHTML = '';
        tourSteps.forEach((s, i) => {
          const dot = document.createElement('button');
          dot.type = 'button';
          dot.setAttribute('aria-label', `Go to step ${i + 1}`);
          dot.className = i === idx
            ? 'w-5 h-2 rounded-full bg-light-primary transition-all'
            : 'w-2 h-2 rounded-full bg-light-surface-container-high hover:bg-light-outline transition-all';
          dot.addEventListener('click', () => goToTourStep(i));
          gDots.appendChild(dot);
        });

        gPrev.hidden = idx === 0;
        gNextLabel.textContent = idx === tourSteps.length - 1 ? 'Finish Tour' : 'Next Page';
        gCard.hidden = false;

        requestAnimationFrame(() => positionPointer(step));
      }

      window.addEventListener('resize', () => {
        if (localStorage.getItem('actilogs-tour-active') === '1') {
          const idx = parseInt(localStorage.getItem('actilogs-tour-step') || '0', 10);
          if (tourSteps[idx]) positionPointer(tourSteps[idx]);
        }
      });

      function endTour(completed) {
        clearSpotlight();
        localStorage.removeItem('actilogs-tour-active');
        localStorage.removeItem('actilogs-tour-step');
        localStorage.setItem('actilogs-tour-seen', '1');
        if (gCard) gCard.hidden = true;
        if (completed && window.showToast) window.showToast('Guided tour completed!');
      }

      function goToTourStep(idx) {
        if (idx < 0 || idx >= tourSteps.length) {
          endTour(true);
          return;
        }
        localStorage.setItem('actilogs-tour-active', '1');
        localStorage.setItem('actilogs-tour-step', String(idx));
        const targetUrl = tourSteps[idx].url;
        if (window.location.href.split('?')[0] !== targetUrl) {
          window.location.href = targetUrl;
        } else {
          renderGlobalTour(idx);
        }
      }

      window.startActiLogsTour = function () {
        goToTourStep(0);
      };

      if (gClose) gClose.addEventListener('click', () => endTour(false));
      if (gPrev) gPrev.addEventListener('click', () => {
        const idx = parseInt(localStorage.getItem('actilogs-tour-step') || '0', 10);
        if (idx > 0) goToTourStep(idx - 1);
      });
      if (gNext) gNext.addEventListener('click', () => {
        const idx = parseInt(localStorage.getItem('actilogs-tour-step') || '0', 10);
        if (idx < tourSteps.length - 1) {
          goToTourStep(idx + 1);
        } else {
          endTour(true);
        }
      });

      @if (session('start_tour'))
        localStorage.removeItem('actilogs-tour-seen');
        goToTourStep(0);
      @else
        if (localStorage.getItem('actilogs-tour-active') === '1') {
          const idx = parseInt(localStorage.getItem('actilogs-tour-step') || '0', 10);
          renderGlobalTour(Math.min(Math.max(idx, 0), tourSteps.length - 1));
        }
      @endif
    })();
  </script>
  @stack('scripts')
</body>
</html>
