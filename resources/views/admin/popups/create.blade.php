


<x-admin-layout>
  @include('admin.popups._popup_preview_modal')
@include('admin.popups._styles_scripts')
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
       <div class="pf-wrap">
  <div class="pf-header">
    <a href="{{ route('admin.popups.index') }}" class="pf-back">← Back to Popups</a>
    <h1 class="pf-title">Create New Popup</h1>
  </div>

  <form action="{{ route('admin.popups.store') }}" method="POST" enctype="multipart/form-data" class="pf-card">
    @csrf
    <div class="pf-grid">
      @include('admin.popups._form')
    </div>
    <div class="pf-footer">
      <a href="{{ route('admin.popups.index') }}" class="pf-btn pf-btn-outline">Cancel</a>
      <button type="submit" class="pf-btn pf-btn-gold">
        <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
        Save Popup
      </button>
    </div>
  </form>
</div>
    </div>

</x-admin-layout>
