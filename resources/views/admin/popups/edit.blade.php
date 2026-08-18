
@include('admin.popups._popup_preview_modal')
@include('admin.popups._styles_scripts')

<x-admin-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
         <div class="pf-wrap">
        <div class="pf-header">
          <a href="{{ route('admin.popups.index') }}" class="pf-back">← Back to Popups</a>
          <h1 class="pf-title">Edit Popup</h1>
        </div>

        <form action="{{ route('admin.popups.update', $popup) }}" method="POST" enctype="multipart/form-data" class="pf-card">
          @csrf @method('PUT')
          <div class="pf-grid">
            @include('admin.popups._form')
          </div>
          <div class="pf-footer">
            <a href="{{ route('admin.popups.index') }}" class="pf-btn pf-btn-outline">Cancel</a>
            <button type="submit" class="pf-btn pf-btn-gold">
              <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
              Update Popup
            </button>
          </div>
        </form>
      </div>
      </div>
    </div>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@400;700&family=EB+Garamond:ital,wght@0,400;0,500;1,400&display=swap');

  :root {
    --gold: #c8922a; --gold-light: #e8b84b; --brown: #2e1a0e;
    --brown-mid: #4a2c14; --cream: #fdf6e9; --divider: #b07830;
  }
  .pf-wrap  { max-width: 860px; margin: 0 auto; padding: 32px 24px; font-family: 'EB Garamond', Georgia, serif; }
  .pf-header { margin-bottom: 24px; }
  .pf-back  { font-family: 'Cinzel', serif; font-size: .7rem; letter-spacing: .1em; color: var(--gold); text-decoration: none; }
  .pf-back:hover { text-decoration: underline; }
  .pf-title { font-family: 'Cinzel', serif; font-size: 1.5rem; font-weight: 700; color: var(--brown); margin-top: 6px; }
  .pf-card  { background: #fff; border: 1px solid #e5d5b5; border-radius: 8px; padding: 32px; box-shadow: 0 2px 12px rgba(100,60,10,.08); }
  .pf-grid  { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
  .pf-group { display: flex; flex-direction: column; gap: 6px; }
  .pf-full  { grid-column: 1 / -1; }
  .pf-label { font-family: 'Cinzel', serif; font-size: .62rem; font-weight: 700; letter-spacing: .13em; color: var(--brown); }
  .pf-optional { color: #b07830; font-weight: 400; }
  .pf-input, .pf-select, .pf-textarea {
    font-family: 'EB Garamond', serif; font-size: .95rem; color: var(--brown);
    background: #faf6ee; border: 1.5px solid #e0cfa0; border-radius: 4px;
    padding: 10px 13px; outline: none; transition: border-color .2s, box-shadow .2s; width: 100%;
  }
  .pf-input:focus, .pf-select:focus, .pf-textarea:focus {
    border-color: var(--gold); box-shadow: 0 0 0 3px rgba(200,146,42,.14);
  }
  .pf-textarea { resize: vertical; min-height: 80px; }
  .pf-hint  { font-size: .78rem; color: #b07830; margin-top: 3px; }

  /* upload box */
  .pf-upload-box {
    border: 2px dashed #e0cfa0; border-radius: 7px; cursor: pointer;
    transition: border-color .2s, background .2s; background: #faf6ee; overflow: hidden;
  }
  .pf-upload-box:hover { border-color: var(--gold); background: #fdf6e9; }
  .pf-upload-inner { padding: 32px; display: flex; flex-direction: column; align-items: center; gap: 8px; }
  .pf-upload-text  { font-family: 'Cinzel', serif; font-size: .72rem; font-weight: 700; letter-spacing: .1em; color: var(--brown); }
  .pf-upload-hint  { font-size: .78rem; color: #b07830; }
  .pf-current-img  { margin-top: 14px; }

  /* toggle switch */
  .pf-switch { display: flex; align-items: center; gap: 12px; cursor: pointer; }
  .pf-switch input[type="checkbox"] { display: none; }
  .pf-switch-slider {
    width: 46px; height: 24px; background: #e5e7eb; border-radius: 12px;
    position: relative; transition: background .25s; flex-shrink: 0;
  }
  .pf-switch-slider::after {
    content: ''; position: absolute; top: 3px; left: 3px;
    width: 18px; height: 18px; border-radius: 50%; background: #fff;
    transition: transform .25s; box-shadow: 0 1px 4px rgba(0,0,0,.2);
  }
  .pf-switch input:checked ~ .pf-switch-slider { background: var(--gold); }
  .pf-switch input:checked ~ .pf-switch-slider::after { transform: translateX(22px); }
  .pf-switch-label { font-size: .88rem; color: #5a3a1a; }

  /* footer */
  .pf-footer { display: flex; justify-content: flex-end; gap: 12px; margin-top: 28px; padding-top: 20px; border-top: 1px solid #f0e8d8; }
  .pf-btn { display: inline-flex; align-items: center; gap: 7px; font-family: 'Cinzel', serif; font-size: .7rem; font-weight: 700; letter-spacing: .12em; padding: 11px 24px; border-radius: 3px; cursor: pointer; border: none; text-decoration: none; transition: background .2s, color .2s; }
  .pf-btn-gold    { background: var(--gold); color: #fff; }
  .pf-btn-gold:hover { background: #a87020; }
  .pf-btn-outline { background: transparent; color: var(--brown); border: 1.5px solid var(--gold); }
  .pf-btn-outline:hover { background: #fdf6e9; }

  /* preview button */
  .pf-preview-btn { display: inline-flex; align-items: center; gap: 7px; font-family: 'Cinzel', serif; font-size: .68rem; font-weight: 700; letter-spacing: .1em; padding: 9px 20px; border-radius: 3px; cursor: pointer; background: transparent; color: var(--brown-mid); border: 1.5px solid #e0cfa0; transition: border-color .2s, background .2s; }
  .pf-preview-btn:hover { border-color: var(--gold); background: #fdf6e9; }

  @media (max-width: 600px) {
    .pf-grid { grid-template-columns: 1fr; }
  }
</style>

<script>
  /* image preview */
  function previewImage(event) {
    const file = event.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(e) {
      const preview = document.getElementById('imagePreview');
      const placeholder = document.getElementById('uploadPlaceholder');
      preview.src = e.target.result;
      preview.style.display = 'block';
      placeholder.style.display = 'none';
    };
    reader.readAsDataURL(file);
  }

  /* live admin preview */
  function showPopupPreview() {
    const title  = document.getElementById('title').value;
    const desc   = document.getElementById('description').value;
    const btnTxt = document.getElementById('button_text').value;
    const btnUrl = document.getElementById('button_url').value;

    document.getElementById('previewTitle').textContent = title || '';
    document.getElementById('previewDesc').textContent  = desc  || '';

    // image
    const previewSrc = document.getElementById('imagePreview').src;
    const imgWrap = document.getElementById('previewImgWrap');
    if (previewSrc && document.getElementById('imagePreview').style.display !== 'none') {
      imgWrap.innerHTML = `<img src="${previewSrc}" style="width:100%;height:200px;object-fit:cover;" alt="preview"/>`;
    } else {
      imgWrap.innerHTML = '';
    }

    // button
    const btnWrap = document.getElementById('previewBtnWrap');
    if (btnTxt) {
      btnWrap.innerHTML = `<a href="${btnUrl || '#'}" style="display:inline-block;font-family:'Cinzel',serif;font-size:.72rem;font-weight:700;letter-spacing:.12em;padding:12px 28px;background:#2e1a0e;color:#fdf6e9;border-radius:3px;text-decoration:none;">${btnTxt}</a>`;
    } else {
      btnWrap.innerHTML = '';
    }

    const overlay = document.getElementById('popupPreviewOverlay');
    overlay.style.display = 'flex';
  }

  /* close preview on backdrop click */
  document.getElementById('popupPreviewOverlay')?.addEventListener('click', function(e) {
    if (e.target === this) this.style.display = 'none';
  });
</script>
</x-admin-layout>