@extends('layouts.app')

@section('title', 'API Documentation')
@section('breadcrumb', 'API Documentation')
@section('header_title', 'REST API Reference')

@section('header_actions')
  <span class="font-mono text-mono-sm px-2.5 py-1 rounded bg-light-surface-container-low dark:bg-dark-surface-container-low border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface-variant">
    v1 • Base: {{ url('/api/v1') }}
  </span>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
  <!-- Endpoint Navigation -->
  <aside class="lg:col-span-1 flex flex-col gap-4">
    <div class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-4 shadow-sm flex flex-col gap-3">
      <h2 class="font-label text-label-md text-light-on-surface-variant uppercase">Endpoints</h2>
      <nav aria-label="API Endpoints" class="flex flex-col gap-1.5">
        <a href="#post-activities" class="flex items-center justify-between gap-2 px-2.5 py-2 rounded bg-light-primary-subtle text-light-on-primary-subtle">
          <span class="font-body text-body-sm">Track Activity</span>
          <span class="px-1.5 py-0.5 rounded-sm bg-success-container text-on-success-container font-mono text-mono-sm">POST</span>
        </a>
        <a href="#get-projects" class="flex items-center justify-between gap-2 px-2.5 py-2 rounded hover:bg-light-surface-container-low text-light-on-surface dark:text-dark-on-surface">
          <span class="font-body text-body-sm">List Projects</span>
          <span class="px-1.5 py-0.5 rounded-sm bg-info-container text-on-info-container font-mono text-mono-sm">GET</span>
        </a>
        <a href="#put-project" class="flex items-center justify-between gap-2 px-2.5 py-2 rounded hover:bg-light-surface-container-low text-light-on-surface dark:text-dark-on-surface">
          <span class="font-body text-body-sm">Update Project</span>
          <span class="px-1.5 py-0.5 rounded-sm bg-warning-container text-on-warning-container font-mono text-mono-sm">PUT</span>
        </a>
        <a href="#delete-key" class="flex items-center justify-between gap-2 px-2.5 py-2 rounded hover:bg-light-surface-container-low text-light-on-surface dark:text-dark-on-surface">
          <span class="font-body text-body-sm">Revoke API Key</span>
          <span class="px-1.5 py-0.5 rounded-sm bg-light-error-container text-light-on-error-container font-mono text-mono-sm">DELETE</span>
        </a>
      </nav>
    </div>
  </aside>

  <!-- Documentation Content -->
  <div class="lg:col-span-3 flex flex-col gap-8">
    <!-- Authentication -->
    <section class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-6 shadow-sm flex flex-col gap-3">
      <h2 class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Authentication</h2>
      <p class="font-body text-body-md text-light-on-surface-variant">
        Authenticate all requests using a Bearer token in the <code class="font-mono text-mono-sm px-1.5 py-0.5 rounded-sm bg-light-surface-container-low text-light-on-surface">Authorization</code> header.
      </p>
      <div class="relative rounded-md bg-code-surface text-on-code-surface p-4 font-mono text-mono-sm overflow-x-auto">
        <button type="button" class="copy-code-btn absolute top-3 right-3 px-2.5 py-1 rounded-sm bg-code-surface-elevated text-on-code-surface hover:opacity-90 font-label text-label-sm">Copy</button>
        <code>Authorization: Bearer af_live_your_secret_key</code>
      </div>
    </section>

    <!-- Endpoint: POST /v1/activities -->
    <section id="post-activities" class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-6 shadow-sm flex flex-col gap-5">
      <header class="flex flex-wrap items-center gap-3">
        <span class="px-2.5 py-1 rounded-sm bg-success-container text-on-success-container font-mono text-mono-sm">POST</span>
        <code class="font-mono text-mono-md text-light-on-surface dark:text-dark-on-surface">/api/v1/activities</code>
      </header>
      <p class="font-body text-body-md text-light-on-surface-variant">Ingests a single user activity event into the project associated with the API key.</p>

      <!-- Request Parameters -->
      <div class="flex flex-col gap-2">
        <h3 class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface">Request Parameters</h3>
        <div class="border border-light-outline-variant dark:border-dark-outline-variant rounded overflow-x-auto">
          <table class="w-full text-left border-collapse">
            <tbody class="divide-y divide-light-outline-variant dark:divide-dark-outline-variant">
              <tr>
                <td class="px-4 py-2.5 font-mono text-mono-sm text-light-on-surface dark:text-dark-on-surface">external_user_id <span class="text-light-error">*</span></td>
                <td class="px-4 py-2.5 font-mono text-mono-sm text-light-on-surface-variant">string</td>
                <td class="px-4 py-2.5 font-body text-body-sm text-light-on-surface-variant">Unique identifier of the user in your system.</td>
              </tr>
              <tr>
                <td class="px-4 py-2.5 font-mono text-mono-sm text-light-on-surface dark:text-dark-on-surface">event <span class="text-light-error">*</span></td>
                <td class="px-4 py-2.5 font-mono text-mono-sm text-light-on-surface-variant">string</td>
                <td class="px-4 py-2.5 font-body text-body-sm text-light-on-surface-variant">Dot-delimited event name (e.g. <code class="font-mono">invoice.paid</code>).</td>
              </tr>
              <tr>
                <td class="px-4 py-2.5 font-mono text-mono-sm text-light-on-surface dark:text-dark-on-surface">metadata</td>
                <td class="px-4 py-2.5 font-mono text-mono-sm text-light-on-surface-variant">object</td>
                <td class="px-4 py-2.5 font-body text-body-sm text-light-on-surface-variant">Optional key-value JSON payload.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- JSON Request & Response -->
      <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
        <div class="flex flex-col gap-2">
          <span class="font-label text-label-md text-light-on-surface-variant">Request Body</span>
          <div class="relative rounded-md bg-code-surface text-on-code-surface p-4 font-mono text-mono-sm overflow-x-auto">
            <button type="button" class="copy-code-btn absolute top-3 right-3 px-2.5 py-1 rounded-sm bg-code-surface-elevated text-on-code-surface hover:opacity-90 font-label text-label-sm">Copy</button>
            <pre><code>{
  "external_user_id": "usr_9f8a21",
  "event": "invoice.paid",
  "description": "Invoice #INV-4092 settled",
  "metadata": {
    "amount_cents": 14900,
    "currency": "USD"
  }
}</code></pre>
          </div>
        </div>
        <div class="flex flex-col gap-2">
          <span class="font-label text-label-md text-light-on-surface-variant">201 Created Response</span>
          <div class="relative rounded-md bg-code-surface text-on-code-surface p-4 font-mono text-mono-sm overflow-x-auto">
            <button type="button" class="copy-code-btn absolute top-3 right-3 px-2.5 py-1 rounded-sm bg-code-surface-elevated text-on-code-surface hover:opacity-90 font-label text-label-sm">Copy</button>
            <pre><code>{
  "id": "act_1042",
  "project_id": 1,
  "event": "invoice.paid",
  "created_at": "2026-12-21T16:48:12Z"
}</code></pre>
          </div>
        </div>
      </div>
    </section>

    <!-- Other Core Endpoints -->
    <section id="get-projects" class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-6 shadow-sm flex flex-col gap-3">
      <header class="flex items-center gap-3">
        <span class="px-2.5 py-1 rounded-sm bg-info-container text-on-info-container font-mono text-mono-sm">GET</span>
        <code class="font-mono text-mono-md text-light-on-surface dark:text-dark-on-surface">/api/v1/projects</code>
      </header>
      <p class="font-body text-body-sm text-light-on-surface-variant">Returns all projects belonging to the authenticated Sanctum user.</p>
    </section>

    <section id="put-project" class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-6 shadow-sm flex flex-col gap-3">
      <header class="flex items-center gap-3">
        <span class="px-2.5 py-1 rounded-sm bg-warning-container text-on-warning-container font-mono text-mono-sm">PUT</span>
        <code class="font-mono text-mono-md text-light-on-surface dark:text-dark-on-surface">/api/v1/projects/{id}</code>
      </header>
      <p class="font-body text-body-sm text-light-on-surface-variant">Updates the name or website URL of an existing project.</p>
    </section>

    <section id="delete-key" class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md p-6 shadow-sm flex flex-col gap-3">
      <header class="flex items-center gap-3">
        <span class="px-2.5 py-1 rounded-sm bg-light-error-container text-light-on-error-container font-mono text-mono-sm">DELETE</span>
        <code class="font-mono text-mono-md text-light-on-surface dark:text-dark-on-surface">/api/v1/keys/{id}</code>
      </header>
      <p class="font-body text-body-sm text-light-on-surface-variant">Revokes an API key immediately so it can no longer authenticate requests.</p>
    </section>
  </div>
</div>
@endsection

@push('scripts')
<script>
  document.querySelectorAll('.copy-code-btn').forEach((btn) => {
    btn.addEventListener('click', () => {
      const code = btn.parentElement.querySelector('code')?.textContent || '';
      if (navigator.clipboard) navigator.clipboard.writeText(code).catch(() => {});
      const original = btn.textContent;
      btn.textContent = 'Copied';
      setTimeout(() => { btn.textContent = original; }, 1600);
    });
  });
</script>
@endpush
