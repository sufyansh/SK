

<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
          <div class="popup-admin-wrap">

            <div class="pa-header">
              <h1 class="pa-title">Popup Manager</h1>
              <a href="{{ route('admin.popups.create') }}" class="pa-btn pa-btn-gold">
                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                New Popup
              </a>
            </div>

            @if(session('success'))
              <div class="pa-alert pa-alert-success">{{ session('success') }}</div>
            @endif

            <div class="pa-card">
              <table class="pa-table">
                <thead>
                  <tr>
                    <th>Preview</th>
                    <th>Title</th>
                    <th>Display Rule</th>
                    <th>Delay</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($popups as $popup)
                  <tr>
                    <td>
                      @if($popup->image)
                        <img src="{{ Storage::url($popup->image) }}" alt="popup" class="pa-thumb"/>
                      @else
                        <div class="pa-no-img">No Image</div>
                      @endif
                    </td>
                    <td>
                      <strong>{{ $popup->title ?: '(No title)' }}</strong>
                      @if($popup->description)
                        <p class="pa-subdesc">{{ Str::limit($popup->description, 60) }}</p>
                      @endif
                    </td>
                    <td><span class="pa-badge pa-badge-blue">{{ str_replace('_', ' ', $popup->display_on) }}</span></td>
                    <td>{{ $popup->delay_seconds }}s</td>
                    <td>
                      <form action="{{ route('admin.popups.toggle', $popup) }}" method="POST" style="display:inline">
                        @csrf @method('PATCH')
                        <button type="submit" class="pa-toggle {{ $popup->is_active ? 'active' : '' }}">
                          {{ $popup->is_active ? 'Active' : 'Inactive' }}
                        </button>
                      </form>
                    </td>
                    <td class="pa-actions">
                      <a href="{{ route('admin.popups.edit', $popup) }}" class="pa-btn pa-btn-sm pa-btn-outline">Edit</a>
                      <form action="{{ route('admin.popups.destroy', $popup) }}" method="POST" style="display:inline"
                            onsubmit="return confirm('Delete this popup?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="pa-btn pa-btn-sm pa-btn-danger">Delete</button>
                      </form>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="6" style="text-align:center; padding:40px; color:#999;">
                      No popups yet. <a href="{{ route('admin.popups.create') }}">Create your first one →</a>
                    </td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
              <div class="pa-pagination">{{ $popups->links() }}</div>
            </div>

          </div>
      </div>
    </div>

</x-admin-layout>

