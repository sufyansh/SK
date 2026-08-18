{{-- resources/views/admin/popups/_form.blade.php --}}
{{-- Shared between create and edit --}}

@if($errors->any())
  <div class="pa-alert" style="background:#fee2e2;border:1px solid #fca5a5;color:#991b1b;margin-bottom:20px;padding:12px 18px;border-radius:4px;">
    <ul style="margin:0;padding-left:16px;">
      @foreach($errors->all() as $error)
        <li style="font-size:.9rem;">{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

{{-- IMAGE UPLOAD --}}
<div class="pf-group pf-full">
  <label class="pf-label">POPUP IMAGE</label>
  <div class="pf-upload-box" id="uploadBox" onclick="document.getElementById('imageInput').click()">
    <div class="pf-upload-inner" id="uploadPlaceholder">
      <svg viewBox="0 0 48 48" width="44" height="44" fill="none" stroke="#c8922a" stroke-width="1.5">
        <rect x="4" y="8" width="40" height="32" rx="4"/>
        <circle cx="17" cy="20" r="4"/>
        <path d="M4 32l10-10 8 8 6-6 16 14"/>
      </svg>
      <p class="pf-upload-text">Click to upload image</p>
      <p class="pf-upload-hint">JPG, PNG, GIF, WebP — max 3 MB</p>
    </div>
    <img id="imagePreview" src="" alt="preview"
         style="display:none; width:100%; height:200px; object-fit:cover; border-radius:6px;"/>
  </div>
  <input type="file" id="imageInput" name="image" accept="image/*" style="display:none;" onchange="previewImage(event)"/>

  @if(isset($popup) && $popup->image)
    <div class="pf-current-img">
      <p class="pf-label" style="margin-bottom:8px;">CURRENT IMAGE</p>
      <img src="{{ Storage::url($popup->image) }}" alt="current" style="width:180px; height:120px; object-fit:cover; border-radius:5px; border:1.5px solid #e0cfa0;"/>
      <p style="font-size:.78rem;color:#b07830;margin-top:6px;">Upload a new file to replace it.</p>
    </div>
  @endif
</div>

{{-- TITLE --}}
<div class="pf-group pf-full">
  <label class="pf-label" for="title">POPUP TITLE <span class="pf-optional">(optional)</span></label>
  <input type="text" name="title" id="title" class="pf-input" placeholder="e.g. Special Offer – 20% Off Tonight!"
         value="{{ old('title', $popup->title ?? '') }}"/>
</div>

{{-- DESCRIPTION --}}
<div class="pf-group pf-full">
  <label class="pf-label" for="description">DESCRIPTION <span class="pf-optional">(optional)</span></label>
  <textarea name="description" id="description" class="pf-textarea" rows="3"
            placeholder="Short message to show inside the popup…">{{ old('description', $popup->description ?? '') }}</textarea>
</div>

{{-- CTA BUTTON --}}
<div class="pf-group">
  <label class="pf-label" for="button_text">BUTTON LABEL <span class="pf-optional">(optional)</span></label>
  <input type="text" name="button_text" id="button_text" class="pf-input" placeholder="e.g. Reserve Now"
         value="{{ old('button_text', $popup->button_text ?? '') }}"/>
</div>
<div class="pf-group">
  <label class="pf-label" for="button_url">BUTTON URL <span class="pf-optional">(optional)</span></label>
  <input type="url" name="button_url" id="button_url" class="pf-input" placeholder="https://..."
         value="{{ old('button_url', $popup->button_url ?? '') }}"/>
</div>

{{-- DISPLAY RULE --}}
<div class="pf-group">
  <label class="pf-label" for="display_on">SHOW POPUP</label>
  <select name="display_on" id="display_on" class="pf-select">
    @foreach(['every_visit' => 'Every Visit', 'once_per_session' => 'Once Per Session', 'once_per_day' => 'Once Per Day'] as $val => $label)
      <option value="{{ $val }}" {{ old('display_on', $popup->display_on ?? 'once_per_session') === $val ? 'selected' : '' }}>
        {{ $label }}
      </option>
    @endforeach
  </select>
</div>

{{-- DELAY --}}
<div class="pf-group">
  <label class="pf-label" for="delay_seconds">DELAY (SECONDS)</label>
  <input type="number" name="delay_seconds" id="delay_seconds" class="pf-input" min="0" max="60"
         value="{{ old('delay_seconds', $popup->delay_seconds ?? 1) }}"/>
  <p class="pf-hint">How many seconds after page load before the popup appears.</p>
</div>

{{-- ACTIVE TOGGLE --}}
<div class="pf-group pf-full">
  <label class="pf-label">STATUS</label>
  <label class="pf-switch">
    <input type="hidden" name="is_active" value="0"/>
    <input type="checkbox" name="is_active" value="1"
           {{ old('is_active', $popup->is_active ?? true) ? 'checked' : '' }}/>
    <span class="pf-switch-slider"></span>
    <span class="pf-switch-label">Active (only one popup can be active at a time)</span>
  </label>
</div>

{{-- PREVIEW --}}
<div class="pf-group pf-full">
  <button type="button" class="pf-preview-btn" onclick="showPopupPreview()">
    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
    Preview Popup
  </button>
</div>
