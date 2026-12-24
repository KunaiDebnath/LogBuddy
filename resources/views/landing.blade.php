<!DOCTYPE html>
<html lang="en">
<head>
  @section('title', 'Simple Website Activity Tracking')
  @include('partials.tailwind-head')
</head>
<body class="bg-light-surface text-light-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col bg-light-surface">
    <!-- Top Site Navigation -->
    <header class="sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant">
      <div class="max-w-[1280px] mx-auto px-5 sm:px-8 h-16 flex items-center justify-between gap-4">
        <a href="#top" class="flex items-center gap-2.5">
          <span class="w-8 h-8 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
            @include('partials.logo-icon', ['class' => 'w-5 h-5'])
          </span>
          <span class="font-headline text-headline-md text-light-on-surface tracking-tight">LogBuddy</span>
        </a>

        <nav aria-label="Site navigation" class="hidden md:flex items-center gap-8">
          <a href="#api-keys" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change">Read &amp; Write Keys</a>
          <a href="#how-it-works" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change">How It Works</a>
          <a href="#benefits" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change">Features</a>
        </nav>

        <div class="flex items-center gap-3">
          <a href="{{ route('dashboard') }}" class="hidden sm:inline-flex px-3.5 py-2 rounded text-light-on-surface-variant hover:text-light-on-surface font-label text-label-lg transition-colors duration-state-change">View Dashboard</a>
          <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="inline-flex items-center justify-center px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-lg shadow-sm transition-colors duration-state-change">
            <span>Get Started Free</span>
          </a>
        </div>
      </div>
    </header>

    <main id="top" class="flex-1 flex flex-col">
      <!-- Hero Section -->
      <section class="max-w-[1280px] mx-auto w-full px-5 sm:px-8 py-16 lg:py-20 lg:min-h-[calc(100vh-4rem)] grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        <div class="lg:col-span-6 flex flex-col gap-7">
          <div class="inline-flex items-center gap-2 self-start px-3 py-1 rounded-full bg-light-primary-subtle text-light-on-primary-subtle">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">verified</span>
            <span class="font-label text-label-sm">Real-Time Clarity for Every Website</span>
          </div>

          <h1 class="font-headline text-display-lg text-light-on-surface text-balance">
            See every user action, clearly and effortlessly
          </h1>

          <p class="font-body text-body-md text-light-on-surface-variant max-w-prose text-pretty">
            LogBuddy records user logins, profile updates, and orders in one clean timeline. Separate Read and Write API keys keep your website data safe without complicated setup.
          </p>

          <div class="flex flex-wrap items-center gap-3 pt-2">
            <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-lg shadow-sm transition-colors duration-state-change">
              <span>Start Tracking Free</span>
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
            </a>
            <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-on-surface hover:bg-light-surface-container-low font-label text-label-lg shadow-sm transition-colors duration-state-change">
              <span>Explore Live Dashboard</span>
            </a>
          </div>
        </div>

        <!-- Clean Visual Activity Preview Card -->
        <div class="lg:col-span-6">
          <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-lg shadow-md p-6 sm:p-8 flex flex-col gap-5">
            <header class="flex items-center justify-between gap-4 pb-4 border-b border-light-outline-variant">
              <div class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded bg-light-primary-subtle text-light-primary flex items-center justify-center">
                  @include('partials.logo-icon', ['class' => 'w-5 h-5'])
                </span>
                <div>
                  <h2 class="font-title text-title-md text-light-on-surface">Live Activity Stream</h2>
                  <p class="font-body text-body-sm text-light-on-surface-variant">BrightShop Store • Updated just now</p>
                </div>
              </div>
              <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-success" aria-hidden="true"></span>
                <span>Active</span>
              </span>
            </header>

            <ul class="flex flex-col gap-3.5">
              <li class="flex items-center justify-between gap-3 p-3.5 rounded bg-light-surface-container-low/60 border border-light-outline-variant">
                <div class="flex items-center gap-3 min-w-0">
                  <span class="w-9 h-9 rounded-full bg-light-primary-subtle text-light-on-primary-subtle font-label text-label-sm flex items-center justify-center shrink-0">102</span>
                  <div class="min-w-0">
                    <p class="font-label text-label-md text-light-on-surface truncate">USER_102 — Profile Updated</p>
                    <p class="font-body text-body-sm text-light-on-surface-variant truncate">Updated email address</p>
                  </div>
                </div>
                <span class="font-label text-label-md text-light-on-surface-variant shrink-0">Just now</span>
              </li>

              <li class="flex items-center justify-between gap-3 p-3.5 rounded bg-light-surface-container-low/60 border border-light-outline-variant">
                <div class="flex items-center gap-3 min-w-0">
                  <span class="w-9 h-9 rounded-full bg-info-container text-on-info-container font-label text-label-sm flex items-center justify-center shrink-0">104</span>
                  <div class="min-w-0">
                    <p class="font-label text-label-md text-light-on-surface truncate">USER_104 — Login</p>
                    <p class="font-body text-body-sm text-light-on-surface-variant truncate">User logged into the website</p>
                  </div>
                </div>
                <span class="font-label text-label-md text-light-on-surface-variant shrink-0">2m ago</span>
              </li>

              <li class="flex items-center justify-between gap-3 p-3.5 rounded bg-light-surface-container-low/60 border border-light-outline-variant">
                <div class="flex items-center gap-3 min-w-0">
                  <span class="w-9 h-9 rounded-full bg-success-container text-on-success-container font-label text-label-sm flex items-center justify-center shrink-0">108</span>
                  <div class="min-w-0">
                    <p class="font-label text-label-md text-light-on-surface truncate">USER_108 — Order Placed</p>
                    <p class="font-body text-body-sm text-light-on-surface-variant truncate">New order submitted</p>
                  </div>
                </div>
                <span class="font-label text-label-md text-light-on-surface-variant shrink-0">8m ago</span>
              </li>

              <li class="flex items-center justify-between gap-3 p-3.5 rounded bg-light-surface-container-low/60 border border-light-outline-variant">
                <div class="flex items-center gap-3 min-w-0">
                  <span class="w-9 h-9 rounded-full bg-light-primary-subtle text-light-on-primary-subtle font-label text-label-sm flex items-center justify-center shrink-0">115</span>
                  <div class="min-w-0">
                    <p class="font-label text-label-md text-light-on-surface truncate">USER_115 — Subscription Renewed</p>
                    <p class="font-body text-body-sm text-light-on-surface-variant truncate">Monthly plan invoice paid</p>
                  </div>
                </div>
                <span class="font-label text-label-md text-light-on-surface-variant shrink-0">14m ago</span>
              </li>
            </ul>

            <footer class="pt-3 border-t border-light-outline-variant flex items-center justify-between text-light-on-surface-variant">
              <span class="font-body text-body-sm">Showing 4 most recent events</span>
              <a href="{{ route('dashboard') }}" class="font-label text-label-md text-light-primary hover:underline inline-flex items-center gap-1">
                <span>View all logs</span>
                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">arrow_forward</span>
              </a>
            </footer>
          </div>
        </div>
      </section>

      <!-- Two Key Types Explained -->
      <section id="api-keys" class="bg-light-surface-container-lowest border-y border-light-outline-variant py-16 lg:py-20">
        <div class="max-w-[1280px] mx-auto px-5 sm:px-8 flex flex-col gap-10">
          <div class="max-w-2xl flex flex-col gap-2">
            <h2 class="font-headline text-headline-lg text-light-on-surface">Two simple keys for complete control</h2>
            <p class="font-body text-body-md text-light-on-surface-variant">
              Instead of one master password, LogBuddy separates sending data from reading data so your website stays secure.
            </p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
            <!-- Write API Key -->
            <article class="bg-light-surface border border-light-outline-variant rounded-md p-6 sm:p-8 flex flex-col gap-4">
              <div class="flex items-center gap-3.5">
                <span class="w-11 h-11 rounded-md bg-success-container text-on-success-container flex items-center justify-center shrink-0">
                  <span class="material-symbols-outlined text-[22px]" aria-hidden="true">send</span>
                </span>
                <div>
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm mb-1">For Sending Data</span>
                  <h3 class="font-headline text-headline-md text-light-on-surface">Write API Key</h3>
                </div>
              </div>
              <p class="font-body text-body-md text-light-on-surface-variant">
                Used by your website to send user activity information to LogBuddy.
              </p>
              <ul class="flex flex-col gap-2.5 pt-1">
                <li class="flex items-center gap-2.5 text-light-on-surface">
                  <span class="material-symbols-outlined text-[18px] text-success shrink-0" aria-hidden="true">check_circle</span>
                  <span class="font-body text-body-sm">Records user activities automatically.</span>
                </li>
                <li class="flex items-center gap-2.5 text-light-on-surface">
                  <span class="material-symbols-outlined text-[18px] text-success shrink-0" aria-hidden="true">check_circle</span>
                  <span class="font-body text-body-sm">Sends event details and additional context.</span>
                </li>
                <li class="flex items-center gap-2.5 text-light-on-surface">
                  <span class="material-symbols-outlined text-[18px] text-success shrink-0" aria-hidden="true">check_circle</span>
                  <span class="font-body text-body-sm">Allows your website to add new activity records.</span>
                </li>
              </ul>
            </article>

            <!-- Read API Key -->
            <article class="bg-light-surface border border-light-outline-variant rounded-md p-6 sm:p-8 flex flex-col gap-4">
              <div class="flex items-center gap-3.5">
                <span class="w-11 h-11 rounded-md bg-info-container text-on-info-container flex items-center justify-center shrink-0">
                  <span class="material-symbols-outlined text-[22px]" aria-hidden="true">visibility</span>
                </span>
                <div>
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-info-container text-on-info-container font-label text-label-sm mb-1">For Reading Data</span>
                  <h3 class="font-headline text-headline-md text-light-on-surface">Read API Key</h3>
                </div>
              </div>
              <p class="font-body text-body-md text-light-on-surface-variant">
                Used by your website or admin panel to retrieve previously recorded activity information.
              </p>
              <ul class="flex flex-col gap-2.5 pt-1">
                <li class="flex items-center gap-2.5 text-light-on-surface">
                  <span class="material-symbols-outlined text-[18px] text-info shrink-0" aria-hidden="true">check_circle</span>
                  <span class="font-body text-body-sm">View recorded activities in your own admin panel.</span>
                </li>
                <li class="flex items-center gap-2.5 text-light-on-surface">
                  <span class="material-symbols-outlined text-[18px] text-info shrink-0" aria-hidden="true">check_circle</span>
                  <span class="font-body text-body-sm">Retrieve activity history for specific users.</span>
                </li>
                <li class="flex items-center gap-2.5 text-light-on-surface">
                  <span class="material-symbols-outlined text-[18px] text-info shrink-0" aria-hidden="true">check_circle</span>
                  <span class="font-body text-body-sm">Access activity statistics and analytics safely.</span>
                </li>
              </ul>
            </article>
          </div>
        </div>
      </section>

      <!-- How It Works -->
      <section id="how-it-works" class="max-w-[1280px] mx-auto w-full px-5 sm:px-8 py-16 lg:py-20 flex flex-col gap-10">
        <div class="max-w-2xl flex flex-col gap-2">
          <h2 class="font-headline text-headline-lg text-light-on-surface">Up and running in three steps</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">No complicated infrastructure. Connect your website and see live user activity in minutes.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 shadow-sm flex flex-col gap-3">
            <span class="w-9 h-9 rounded-full bg-light-primary text-light-on-primary font-label text-label-md flex items-center justify-center">1</span>
            <h3 class="font-title text-title-md text-light-on-surface">Create Your Project</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant text-balance">Add the website or store you want to monitor.</p>
          </article>

          <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 shadow-sm flex flex-col gap-3">
            <span class="w-9 h-9 rounded-full bg-light-primary text-light-on-primary font-label text-label-md flex items-center justify-center">2</span>
            <h3 class="font-title text-title-md text-light-on-surface">Generate API Keys</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant text-balance">Choose Write keys to send data and Read keys to retrieve data.</p>
          </article>

          <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 shadow-sm flex flex-col gap-3">
            <span class="w-9 h-9 rounded-full bg-light-primary text-light-on-primary font-label text-label-md flex items-center justify-center">3</span>
            <h3 class="font-title text-title-md text-light-on-surface">Track Every Activity</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant text-balance">Watch logins, orders, and updates appear in your dashboard.</p>
          </article>
        </div>
      </section>

      <!-- Benefits -->
      <section id="benefits" class="max-w-[1280px] mx-auto w-full px-5 sm:px-8 pb-16 lg:pb-20 grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="flex items-start gap-3.5">
          <span class="w-10 h-10 rounded bg-light-primary-subtle text-light-primary flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">shield</span>
          </span>
          <div class="flex flex-col gap-1">
            <h3 class="font-title text-title-md text-light-on-surface">Clear Permission Separation</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant">Keep your Read and Write keys separate for every website you manage.</p>
          </div>
        </div>

        <div class="flex items-start gap-3.5">
          <span class="w-10 h-10 rounded bg-light-primary-subtle text-light-primary flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">search</span>
          </span>
          <div class="flex flex-col gap-1">
            <h3 class="font-title text-title-md text-light-on-surface">Instant User History</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant">Look up any user ID to see exactly what actions they took and when.</p>
          </div>
        </div>

        <div class="flex items-start gap-3.5">
          <span class="w-10 h-10 rounded bg-light-primary-subtle text-light-primary flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">insights</span>
          </span>
          <div class="flex flex-col gap-1">
            <h3 class="font-title text-title-md text-light-on-surface">Daily Activity Totals</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant">See today&#39;s activity volume and active projects at a single glance.</p>
          </div>
        </div>
      </section>

      <!-- Final CTA Band (Deep Navy #172554) -->
      <section id="get-started" class="bg-sidebar-navy text-on-sidebar-navy py-14">
        <div class="max-w-[1280px] mx-auto px-5 sm:px-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
          <div class="flex flex-col gap-2 max-w-xl">
            <h2 class="font-headline text-headline-lg text-on-sidebar-navy">Ready to see what happens on your website?</h2>
            <p class="font-body text-body-md text-sidebar-navy-muted">Create your first project in seconds and start tracking user activity today.</p>
          </div>
          <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-lg shadow-sm transition-colors duration-state-change shrink-0">
            <span>Open LogBuddy Dashboard</span>
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
          </a>
        </div>
      </section>
    </main>

    <!-- Footer -->
    <footer class="bg-light-surface-container-lowest border-t border-light-outline-variant py-8">
      <div class="max-w-[1280px] mx-auto px-5 sm:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div class="flex flex-col sm:flex-row items-center gap-2 sm:gap-4">
          <p class="font-body text-body-sm text-light-on-surface-variant">&copy; {{ date('Y') }} LogBuddy. Simple website activity tracking.</p>
          <span class="hidden sm:inline text-light-outline-variant">&bull;</span>
          <p class="font-body text-body-sm text-light-on-surface-variant">Developed by Kunai Debnath</p>
        </div>
        <div class="flex items-center gap-6">
          <a href="#api-keys" class="font-label text-label-md text-light-on-surface-variant hover:text-light-on-surface">API Keys</a>
          <a href="#how-it-works" class="font-label text-label-md text-light-on-surface-variant hover:text-light-on-surface">How It Works</a>
          <a href="{{ route('dashboard') }}" class="font-label text-label-md text-light-on-surface-variant hover:text-light-on-surface">Dashboard</a>
        </div>
      </div>
    </footer>
  </div>
</body>
</html>
