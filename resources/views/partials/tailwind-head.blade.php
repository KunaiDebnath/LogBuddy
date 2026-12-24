<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'LogBuddy') — LogBuddy</title>
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%234F46E5'/%3E%3Cg transform='translate(4,4)' fill='none'%3E%3Crect x='3' y='4' width='6' height='3.5' rx='1.75' fill='white' fill-opacity='0.65'/%3E%3Crect x='11' y='4' width='10' height='3.5' rx='1.75' fill='white'/%3E%3Cpath d='M3 12H7.5L10 8.5L13.5 15.5L16 12H21' stroke='white' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'/%3E%3Crect x='3' y='16.5' width='11' height='3.5' rx='1.75' fill='white'/%3E%3Ccircle cx='19' cy='18.25' r='2' fill='white' fill-opacity='0.85'/%3E%3C/g%3E%3C/svg%3E">
<script>
  (function () {
    const saved = localStorage.getItem('activityflow-theme') || 'light';
    const isDark = saved === 'dark' || (saved === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
    document.documentElement.classList.toggle('dark', isDark);
  })();
</script>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'sidebar-navy': '#172554',
        'on-sidebar-navy': '#FFFFFF',
        'sidebar-navy-muted': '#CBD5E1',
        'sidebar-navy-hover': '#1E3A8A',
        'success': '#15803D',
        'on-success': '#FFFFFF',
        'success-container': '#DCFCE7',
        'on-success-container': '#14532D',
        'warning': '#B45309',
        'on-warning': '#FFFFFF',
        'warning-container': '#FEF3C7',
        'on-warning-container': '#78350F',
        'info': '#0369A1',
        'on-info': '#FFFFFF',
        'info-container': '#E0F2FE',
        'on-info-container': '#0C4A6E',
        'code-surface': '#0F172A',
        'on-code-surface': '#E2E8F0',
        'code-surface-elevated': '#1E293B',
        'light-primary': '#3525CD',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#4F46E5',
        'light-on-primary-container': '#FFFFFF',
        'light-primary-subtle': '#EEF2FF',
        'light-on-primary-subtle': '#312E81',
        'light-secondary': '#58579B',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#E2DFFF',
        'light-on-secondary-container': '#1E1B4B',
        'light-error': '#BA1A1A',
        'light-on-error': '#FFFFFF',
        'light-error-container': '#FEE2E2',
        'light-on-error-container': '#7F1D1D',
        'light-background': '#F8FAFC',
        'light-on-background': '#0F172A',
        'light-surface': '#F8FAFC',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#F1F5F9',
        'light-surface-container': '#E2E8F0',
        'light-surface-container-high': '#CBD5E1',
        'light-on-surface': '#0F172A',
        'light-on-surface-variant': '#475569',
        'light-outline': '#64748B',
        'light-outline-variant': '#E2E8F0',
        'light-inverse-surface': '#0F172A',
        'light-inverse-on-surface': '#F8FAFC',
        'dark-primary': '#C3C0FF',
        'dark-on-primary': '#1D00A5',
        'dark-primary-container': '#4F46E5',
        'dark-on-primary-container': '#FFFFFF',
        'dark-primary-subtle': '#1E1B4B',
        'dark-on-primary-subtle': '#E0E7FF',
        'dark-secondary': '#C3C0FF',
        'dark-on-secondary': '#2A276A',
        'dark-secondary-container': '#312E81',
        'dark-on-secondary-container': '#E0E7FF',
        'dark-error': '#FFB4AB',
        'dark-on-error': '#690005',
        'dark-error-container': '#93000A',
        'dark-on-error-container': '#FFDAD6',
        'dark-background': '#0B0F19',
        'dark-on-background': '#F1F5F9',
        'dark-surface': '#0B0F19',
        'dark-surface-container-lowest': '#111827',
        'dark-surface-container-low': '#1E293B',
        'dark-surface-container': '#334155',
        'dark-surface-container-high': '#475569',
        'dark-on-surface': '#F1F5F9',
        'dark-on-surface-variant': '#94A3B8',
        'dark-outline': '#64748B',
        'dark-outline-variant': '#1E293B',
        'dark-inverse-surface': '#F1F5F9',
        'dark-inverse-on-surface': '#0F172A',
      },
      borderRadius: {
        'sm': '6px',
        'DEFAULT': '8px',
        'md': '12px',
        'lg': '16px',
        'xl': '20px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '32px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"Inter"', 'sans-serif'],
        'headline': ['"Inter"', 'sans-serif'],
        'title': ['"Inter"', 'sans-serif'],
        'body': ['"Inter"', 'sans-serif'],
        'label': ['"Inter"', 'sans-serif'],
        'mono': ['"Source Code Pro"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['36px', { lineHeight: '44px', letterSpacing: '-0.75px', fontWeight: '700' }],
        'display-lg-mobile': ['28px', { lineHeight: '36px', letterSpacing: '-0.5px', fontWeight: '700' }],
        'headline-lg': ['24px', { lineHeight: '32px', letterSpacing: '-0.4px', fontWeight: '600' }],
        'headline-md': ['18px', { lineHeight: '26px', letterSpacing: '-0.2px', fontWeight: '600' }],
        'title-md': ['15px', { lineHeight: '22px', letterSpacing: '-0.1px', fontWeight: '600' }],
        'body-md': ['14px', { lineHeight: '22px', letterSpacing: '0px', fontWeight: '400' }],
        'body-sm': ['13px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '500' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.1px', fontWeight: '500' }],
        'label-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.3px', fontWeight: '600' }],
        'mono-md': ['13px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
        'mono-sm': ['12px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '500' }],
      },
      transitionDuration: {
        'state-change': '120ms',
        'surface-enter': '220ms',
        'surface-exit': '150ms',
      },
      transitionTimingFunction: {
        'state-change': 'ease-out',
        'surface-enter': 'cubic-bezier(0.16, 1, 0.3, 1)',
        'surface-exit': 'cubic-bezier(0.4, 0, 1, 1)',
      },
    },
  },
};
</script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Source+Code+Pro:wght@400;500&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
<style>
  .material-symbols-outlined { display: inline-block; width: 1em; height: 1em; line-height: 1 !important; box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle; }
  [hidden] { display: none !important; }
  @keyframes fadeSlideUp {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
  }
  .animate-enter { animation: fadeSlideUp 220ms cubic-bezier(0.16, 1, 0.3, 1) forwards; }
</style>
