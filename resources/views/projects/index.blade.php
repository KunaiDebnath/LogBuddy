@extends('layouts.app')

@section('title', 'My Projects')
@section('breadcrumb', 'Projects')
@section('header_title', 'My Projects')

@section('content')
<!-- Toolbar: Search, Status Filter, Create Project -->
<div class="flex flex-wrap items-center justify-between gap-4">
  <form method="GET" action="{{ route('projects.index') }}" class="flex flex-wrap items-center gap-3 flex-1 min-w-[260px]">
    <div class="relative flex items-center w-full sm:w-72">
      <span class="material-symbols-outlined text-[18px] text-light-outline absolute left-3 pointer-events-none" aria-hidden="true">search</span>
      <input id="project-search" name="search" type="search" value="{{ request('search') }}" placeholder="Search projects or URLs..."
        class="w-full pl-9 pr-3 py-2 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface placeholder:text-light-outline font-body text-body-sm focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
    </div>
    <select id="status-filter" name="status" onchange="this.form.submit()" aria-label="Filter by status"
      class="px-3 py-2 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-body text-body-sm focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
      <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>All Statuses</option>
      <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
      <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
    </select>
  </form>

  <button id="open-create-modal" type="button"
    class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded bg-light-primary text-light-on-primary font-label text-label-lg shadow-sm hover:bg-light-primary-container active:scale-[0.98] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-light-primary transition-colors duration-state-change ease-state-change">
    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
    <span>Create Project</span>
  </button>
</div>

@if ($errors->any())
  <div role="alert" class="flex items-start gap-2.5 p-3 rounded bg-light-error-container text-light-on-error-container border border-light-error/20">
    <span class="material-symbols-outlined text-[18px] mt-0.5 shrink-0" aria-hidden="true">error</span>
    <span class="font-body text-body-sm">{{ $errors->first() }}</span>
  </div>
@endif

<!-- Projects Table -->
<div class="bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-md shadow-sm overflow-x-auto">
  <table class="w-full text-left border-collapse min-w-[820px]">
    <thead>
      <tr class="border-b border-light-outline-variant dark:border-dark-outline-variant bg-light-surface-container-low/60 dark:bg-dark-surface-container-low/60">
        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Project</th>
        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Status</th>
        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">API Keys</th>
        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Total Activities</th>
        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant">Created</th>
        <th scope="col" class="px-4 py-3 font-label text-label-md text-light-on-surface-variant dark:text-dark-on-surface-variant text-right">Actions</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-light-outline-variant dark:divide-dark-outline-variant">
      @forelse ($projects as $project)
        <tr class="project-row hover:bg-light-surface-container-low/50 dark:hover:bg-dark-surface-container-low/50 transition-colors duration-state-change">
          <td class="px-4 py-3.5">
            <div class="flex flex-col">
              <a href="{{ route('projects.show', $project) }}" class="font-title text-title-md text-light-on-surface dark:text-dark-on-surface hover:text-light-primary">{{ $project->name }}</a>
              <span class="font-mono text-mono-sm text-light-on-surface-variant dark:text-dark-on-surface-variant">{{ $project->website_url }}</span>
            </div>
          </td>
          <td class="px-4 py-3.5">
            @if ($project->status === 'active')
              <span role="status" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-label text-label-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-success" aria-hidden="true"></span>
                <span>Active</span>
              </span>
            @else
              <span role="status" class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-light-surface-container text-light-on-surface-variant font-label text-label-sm">
                <span class="w-1.5 h-1.5 rounded-full bg-light-outline" aria-hidden="true"></span>
                <span>Inactive</span>
              </span>
            @endif
          </td>
          <td class="px-4 py-3.5 font-body text-body-sm text-light-on-surface dark:text-dark-on-surface tabular-nums">{{ $project->active_keys_count }}</td>
          <td class="px-4 py-3.5 font-body text-body-sm text-light-on-surface dark:text-dark-on-surface tabular-nums">{{ number_format($project->activities_count) }}</td>
          <td class="px-4 py-3.5 font-mono text-mono-sm text-light-on-surface-variant dark:text-dark-on-surface-variant tabular-nums">{{ $project->created_at?->format('Y-m-d') }}</td>
          <td class="px-4 py-3.5 text-right">
            <div class="inline-flex items-center gap-1">
              <a href="{{ route('projects.show', $project) }}" class="px-2.5 py-1 rounded text-light-primary hover:bg-light-primary-subtle font-label text-label-md">View</a>
              <button type="button"
                data-edit-url="{{ route('projects.update', $project) }}"
                data-edit-name="{{ $project->name }}"
                data-edit-url-val="{{ $project->website_url }}"
                data-edit-status="{{ $project->status }}"
                class="open-edit-btn px-2.5 py-1 rounded text-light-on-surface-variant hover:bg-light-surface-container-low font-label text-label-md">Edit</button>
              @if ($project->status === 'active')
                <form method="POST" action="{{ route('projects.destroy', $project) }}" class="inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="px-2.5 py-1 rounded text-light-error hover:bg-light-error-container/50 font-label text-label-md">Deactivate</button>
                </form>
              @endif
            </div>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="6" class="px-4 py-10 text-center font-body text-body-sm text-light-on-surface-variant">
            No projects found. Click <strong>Create Project</strong> to add your first application.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

<!-- Create Project Modal -->
<div id="create-project-modal" hidden role="dialog" aria-modal="true" aria-labelledby="modal-title" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-light-on-surface/40">
  <div class="w-full max-w-md bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-lg shadow-xl p-6 flex flex-col gap-5 animate-enter">
    <header class="flex items-center justify-between gap-4">
      <h2 id="modal-title" class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Create Project</h2>
      <button id="close-create-modal" type="button" aria-label="Close modal" class="inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant hover:bg-light-surface-container-low">
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
      </button>
    </header>
    <form method="POST" action="{{ route('projects.store') }}" class="flex flex-col gap-4">
      @csrf
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Project name</span>
        <input name="name" type="text" placeholder="e.g. Notification Worker" required
          class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface placeholder:text-light-outline font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Website URL</span>
        <input name="website_url" type="url" placeholder="https://notify.acme.dev" required
          class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface placeholder:text-light-outline font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
      </label>
      <footer class="flex items-center justify-end gap-2 pt-2">
        <button id="cancel-create-modal" type="button" class="px-4 py-2 rounded text-light-on-surface-variant hover:bg-light-surface-container-low font-label text-label-lg">Cancel</button>
        <button type="submit" class="px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-lg shadow-sm">Create Project</button>
      </footer>
    </form>
  </div>
</div>

<!-- Edit Project Modal -->
<div id="edit-project-modal" hidden role="dialog" aria-modal="true" aria-labelledby="edit-modal-title" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-light-on-surface/40">
  <div class="w-full max-w-md bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant rounded-lg shadow-xl p-6 flex flex-col gap-5 animate-enter">
    <header class="flex items-center justify-between gap-4">
      <h2 id="edit-modal-title" class="font-headline text-headline-md text-light-on-surface dark:text-dark-on-surface">Edit Project</h2>
      <button id="close-edit-modal" type="button" aria-label="Close modal" class="inline-flex items-center justify-center w-8 h-8 rounded text-light-on-surface-variant hover:bg-light-surface-container-low">
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
      </button>
    </header>
    <form id="edit-project-form" method="POST" action="" class="flex flex-col gap-4">
      @csrf
      @method('PUT')
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Project name</span>
        <input id="edit-project-name" name="name" type="text" required
          class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Website URL</span>
        <input id="edit-project-url" name="website_url" type="url" required
          class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
      </label>
      <label class="flex flex-col gap-1.5">
        <span class="font-label text-label-md text-light-on-surface dark:text-dark-on-surface">Status</span>
        <select id="edit-project-status" name="status"
          class="w-full px-3.5 py-2.5 rounded bg-light-surface-container-lowest dark:bg-dark-surface-container-lowest border border-light-outline-variant dark:border-dark-outline-variant text-light-on-surface dark:text-dark-on-surface font-body text-body-md focus:border-light-primary focus:ring-2 focus:ring-light-primary/20 focus:outline-none">
          <option value="active">Active</option>
          <option value="inactive">Inactive</option>
        </select>
      </label>
      <footer class="flex items-center justify-end gap-2 pt-2">
        <button id="cancel-edit-modal" type="button" class="px-4 py-2 rounded text-light-on-surface-variant hover:bg-light-surface-container-low font-label text-label-lg">Cancel</button>
        <button type="submit" class="px-4 py-2 rounded bg-light-primary text-light-on-primary hover:bg-light-primary-container font-label text-label-lg shadow-sm">Save Changes</button>
      </footer>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
  (function () {
    const createModal = document.getElementById('create-project-modal');
    document.getElementById('open-create-modal').addEventListener('click', () => { createModal.hidden = false; });
    document.getElementById('close-create-modal').addEventListener('click', () => { createModal.hidden = true; });
    document.getElementById('cancel-create-modal').addEventListener('click', () => { createModal.hidden = true; });

    const editModal = document.getElementById('edit-project-modal');
    const editForm = document.getElementById('edit-project-form');
    const editName = document.getElementById('edit-project-name');
    const editUrl = document.getElementById('edit-project-url');
    const editStatus = document.getElementById('edit-project-status');

    document.querySelectorAll('.open-edit-btn').forEach((btn) => {
      btn.addEventListener('click', () => {
        editForm.action = btn.dataset.editUrl;
        editName.value = btn.dataset.editName;
        editUrl.value = btn.dataset.editUrlVal;
        editStatus.value = btn.dataset.editStatus;
        editModal.hidden = false;
      });
    });
    document.getElementById('close-edit-modal').addEventListener('click', () => { editModal.hidden = true; });
    document.getElementById('cancel-edit-modal').addEventListener('click', () => { editModal.hidden = true; });
  })();
</script>
@endpush
