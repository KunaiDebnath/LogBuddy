@extends('layouts.app')

@section('title', 'API Keys')
@section('breadcrumb', 'API Keys')
@section('header_title', 'API Keys')

@section('content')
<!-- Toolbar -->
<div class="flex flex-wrap items-center justify-between gap-4">
  <p class="font-body text-body-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">
    Keys are hashed at rest. Plaintext secrets are shown only once upon generation.
  </p>
  <button id="open-generate-modal" type="button" @disabled($projects->isEmpty())
    class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg shadow-sm hover:bg-light-primary-container active:scale-[0.98] disabled:opacity-50 transition-colors duration-state-change">
    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
    <span>Generate New API Key</span>
  </button>
</div>

@if ($projects->isEmpty())
  <div class="flex items-start gap-2.5 p-4 rounded-md bg-warning-container text-on-warning-container">
    <span class="material-symbols-outlined text-[18px] mt-0.5 shrink-0" aria-hidden="true">info</span>
    <p class="font-body text-body-sm">You need at least one project before generating an API key. <a href="{{ route('projects.index') }}" class="font-label underline">Create a project first</a>.</p>
  </div>
@endif

@if ($errors->any())
  <div role="alert" class="flex items-start gap-2.5 p-3 rounded bg-light-error-container text-light-on-error-container border border-light-error/20">
    <span class="material-symbols-outlined text-[18px] mt-0.5 shrink-0" aria-hidden="true">error</span>
    <span class="font-body text-body-sm">{{ $errors->first() }}</span>
  </div>
@endif

<!-- Keys Table -->
<div class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md shadow-sm overflow-x-auto">
  <table class="w-full text-left border-collapse min-w-[760px]">
    <thead>
      <tr class="border-b border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container-low/60 dark:bg-dark-surface-container-low/60">
        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Key Name</th>
        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Permission</th>
        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Status</th>
        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Last Used</th>
        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant">Expires</th>
        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant text-right">Actions</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-light-outline-variant dark:divide-dark-outline-variant">
      @forelse ($apiKeys as $apiKey)
        <tr class="hover:bg-light-surface-container-low/50 dark:hover:bg-dark-surface-container-low/50">
          <td class="px-4 py-3.5">
            <div class="flex flex-col">
              <span class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">{{ $apiKey->name }}</span>
              <span class="font-body text-body-sm text-light-on-surface-variant">{{ $apiKey->project?->name ?? '—' }}</span>
            </div>
          </td>
          <td class="px-4 py-3.5">
            @if ($apiKey->permission === 'write')
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">Write</span>
            @else
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-info-container text-on-info-container font-label text-label-sm">Read</span>
            @endif
          </td>
          <td class="px-4 py-3.5">
            @if ($apiKey->status === 'active')
              <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-success"></span>
                <span>Active</span>
              </span>
            @else
              <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-light-error-container text-light-on-error-container font-label text-label-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-light-error"></span>
                <span>Revoked</span>
              </span>
            @endif
          </td>
          <td class="px-4 py-3.5 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $apiKey->last_used_at?->format('Y-m-d H:i') ?? 'Never' }}</td>
          <td class="px-4 py-3.5 font-mono text-mono-sm text-light-on-surface-variant tabular-nums">{{ $apiKey->expires_at?->format('Y-m-d') ?? 'Never' }}</td>
          <td class="px-4 py-3.5 text-right">
            @if ($apiKey->status === 'active')
              <form method="POST" action="{{ route('api-keys.destroy', $apiKey) }}" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3 py-1 rounded text-light-error hover:bg-light-error-container/50 font-label text-label-md">Revoke</button>
              </form>
            @else
              <span class="font-label text-label-md text-light-outline">Revoked</span>
            @endif
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="6" class="px-4 py-10 text-center font-body text-body-sm text-light-on-surface-variant">
            No API keys generated yet.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

<!-- Generate API Key Modal -->
<div id="generate-key-modal" hidden role="dialog" aria-modal="true" aria-labelledby="gen-modal-title" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-light-on-surface/40">
  <div class="w-full max-w-md bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-lg shadow-xl p-6 flex flex-col gap-5 animate-enter">
    <header class="flex items-center justify-between gap-4">
      <h2 id="gen-modal-title" class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Generate New API Key</h2>
      <button id="close-gen-modal" type="button" aria-label="Close modal" class="inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant hover:bg-light-surface-container-low">
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
      </button>
    </header>
    <form method="POST" action="{{ route('api-keys.store') }}" class="flex flex-col gap-4">
      @csrf
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Project</span>
        <select name="project_id" required class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
          @foreach ($projects as $project)
            <option value="{{ $project->id }}">{{ $project->name }}</option>
          @endforeach
        </select>
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Key name</span>
        <input name="name" type="text" placeholder="e.g. Webhook Worker Production" required
          class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Permission</span>
        <select name="permission" class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
          <option value="write">Write (Ingest &amp; Read activities)</option>
          <option value="read">Read (Query logs &amp; analytics only)</option>
        </select>
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Expiration date (optional)</span>
        <input name="expires_at" type="date"
          class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
      </label>
      <footer class="flex items-center justify-end gap-2 pt-2">
        <button id="cancel-gen-modal" type="button" class="px-4 py-2 rounded text-light-on-surface-variant hover:bg-light-surface-container-low font-label text-label-lg">Cancel</button>
        <button type="submit" class="px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-lg shadow-sm">Generate Key</button>
      </footer>
    </form>
  </div>
</div>

<!-- One-Time Plain Key Reveal Modal -->
@if (session('plain_key'))
<div id="reveal-key-modal" role="dialog" aria-modal="true" aria-labelledby="reveal-modal-title" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-light-on-surface/40">
  <div class="w-full max-w-md bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-lg shadow-xl p-6 flex flex-col gap-5 animate-enter">
    <header class="flex items-center gap-2.5">
      <span class="w-9 h-9 rounded-full bg-success-container text-on-success-container flex items-center justify-center">
        <span class="material-symbols-outlined text-[20px]">verified</span>
      </span>
      <h2 id="reveal-modal-title" class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">API Key Generated</h2>
    </header>

    <div class="flex items-start gap-2.5 p-3.5 rounded bg-warning-container text-on-warning-container">
      <span class="material-symbols-outlined text-[18px] mt-0.5 shrink-0">warning</span>
      <p class="font-body text-body-sm">Copy this key now. For your security, it will only be displayed once and cannot be retrieved again.</p>
    </div>

    <div class="flex items-center gap-2 p-3 rounded bg-code-surface text-on-code-surface border border-light-outline-variant">
      <code id="plain-api-key" class="font-mono text-mono-sm flex-1 break-all">{{ session('plain_key') }}</code>
      <button id="copy-key-btn" type="button" class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-sm bg-code-surface-elevated text-on-code-surface hover:opacity-90 font-label text-label-sm shrink-0">
        <span class="material-symbols-outlined text-[15px]">content_copy</span>
        <span>Copy</span>
      </button>
    </div>

    <footer class="flex justify-end">
      <button id="close-reveal-modal" type="button" class="px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-lg">Done</button>
    </footer>
  </div>
</div>
@endif
@endsection

@push('scripts')
<script>
  (function () {
    const genModal = document.getElementById('generate-key-modal');
    const openBtn = document.getElementById('open-generate-modal');
    if (openBtn && genModal) {
      openBtn.addEventListener('click', () => { genModal.hidden = false; });
      document.getElementById('close-gen-modal').addEventListener('click', () => { genModal.hidden = true; });
      document.getElementById('cancel-gen-modal').addEventListener('click', () => { genModal.hidden = true; });
    }

    const revModal = document.getElementById('reveal-key-modal');
    const closeRev = document.getElementById('close-reveal-modal');
    const copyBtn = document.getElementById('copy-key-btn');
    if (closeRev && revModal) {
      closeRev.addEventListener('click', () => { revModal.hidden = true; });
    }
    if (copyBtn) {
      copyBtn.addEventListener('click', () => {
        const key = document.getElementById('plain-api-key').textContent;
        if (navigator.clipboard) navigator.clipboard.writeText(key).catch(() => {});
        if (window.showToast) window.showToast('API key copied to clipboard');
      });
    }
  })();
</script>
@endpush
