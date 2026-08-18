{{--
  resources/views/components/site-popup.blade.php
  FIXED VERSION — with debug mode + all common issues resolved
--}}

@php
  /** @var \App\Models\Popup|null $popup */
  $popup = $popup ?? (isset($popup) ? $popup : null);

  // If $popup wasn't shared via View::composer, try fetching directly
  if (is_null($popup)) {
      try {
          $popup = \App\Models\Popup::where('is_active', true)->latest()->first();
      } catch (\Exception $e) {
          $popup = null;
      }
  }
@endphp

{{-- ══ DEBUG PANEL (remove after fixing) ══ --}}
@if(config('app.debug') && request()->has('popup_debug'))
<div style="position:fixed;bottom:20px;left:20px;z-index:99999;background:#1e1e1e;color:#00ff00;font-family:monospace;font-size:12px;padding:16px;border-radius:6px;max-width:400px;border:1px solid #444;">
  <strong style="color:#ffcc00;">🔍 POPUP DEBUG</strong><br><br>
  @if($popup)
    <span style="color:#00ff00;">✓ Popup found in DB</span><br>
    ID: {{ $popup->id }}<br>
    Title: {{ $popup->title ?? '(none)' }}<br>
    is_active: {{ $popup->is_active ? 'YES ✓' : 'NO ✗' }}<br>
    display_on: {{ $popup->display_on }}<br>
    delay: {{ $popup->delay_seconds }}s<br>
    image: {{ $popup->image ?? '(none)' }}<br>
    has_image_file: {{ $popup->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($popup->image) ? 'YES ✓' : 'NO ✗' }}
  @else
    <span style="color:#ff4444;">✗ No active popup found</span><br>
    Check: is_active = 1 in database?
  @endif
</div>
@endif

@if($popup)
{{-- ══════ SITE POPUP ══════ --}}
<div id="sitePopupOverlay" class="sp-overlay" role="dialog" aria-modal="true">
  <div class="sp-box" id="sitePopupBox">

    <button class="sp-close" id="spClose" aria-label="Close popup" type="button">
      <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round">
        <line x1="18" y1="6" x2="6" y2="18"/>
        <line x1="6" y1="6" x2="18" y2="18"/>
      </svg>
    </button>

    @if($popup->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($popup->image))
      <div class="sp-img-wrap">
        <img src="{{ Storage::url($popup->image) }}" alt="{{ $popup->title ?? 'Popup' }}" class="sp-img"/>
      </div>
    @endif

    @if($popup->title || $popup->description || $popup->button_text)
    <div class="sp-body">
      @if($popup->title)
        <div class="sp-orn">
          <span class="sp-line"></span>
          <span class="sp-diamond"></span>
          <span class="sp-line sp-line-short"></span>
        </div>
        <h2 class="sp-title">{{ $popup->title }}</h2>
      @endif

      @if($popup->description)
        <p class="sp-desc">{{ $popup->description }}</p>
      @endif

      @if($popup->button_text)
        <a href="{{ $popup->button_url ?? '#' }}" class="sp-btn" id="spCta">
          {{ $popup->button_text }}
        </a>
      @endif
    </div>
    @endif

  </div>
</div>

<style>
  .sp-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(10, 4, 0, 0.72);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    z-index: 99999; /* very high so nothing covers it */
    align-items: center;
    justify-content: center;
    padding: 16px;
  }
  /* Use .sp-show to display — NOT animation-based display:flex */
  .sp-overlay.sp-show {
    display: flex;
    animation: spFadeIn .3s ease forwards;
  }
  @keyframes spFadeIn {
    from { opacity: 0; }
    to   { opacity: 1; }
  }

  .sp-box {
    position: relative;
    background: #fdf6e9;
    background-image: linear-gradient(160deg, #faf3e2 0%, #f0ddb5 100%);
    border: 2px solid #c8922a;
    border-radius: 10px;
    max-width: 500px;
    width: 100%;
    max-height: 90vh;       /* never taller than viewport */
    overflow-y: auto;       /* scroll if image + text is very tall */
    overflow-x: hidden;
    box-shadow: 0 24px 64px rgba(0,0,0,.5);
    animation: spSlideUp .4s cubic-bezier(.2,.8,.3,1) forwards;
  }
  @keyframes spSlideUp {
    from { transform: translateY(32px); opacity: 0; }
    to   { transform: translateY(0);    opacity: 1; }
  }

  /* corner ornaments */
  .sp-box::before,
  .sp-box::after {
    content: '';
    position: absolute;
    width: 36px; height: 36px;
    border: 1.5px solid rgba(200,146,42,.45);
    pointer-events: none; z-index: 1;
  }
  .sp-box::before { top: 8px; left: 8px; border-right: none; border-bottom: none; }
  .sp-box::after  { bottom: 8px; right: 8px; border-left: none; border-top: none; }

  .sp-close {
    position: absolute; top: 10px; right: 10px; z-index: 10;
    width: 32px; height: 32px; border-radius: 50%;
    background: rgba(46,26,14,.7);
    border: 1.5px solid rgba(200,146,42,.6);
    color: #f0d080; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: background .2s, transform .2s;
    padding: 0;
  }
  .sp-close:hover { background: rgba(46,26,14,1); transform: rotate(90deg); }

  .sp-img-wrap { width: 100%; overflow: hidden; }
  .sp-img { width: 100%; height: auto; display: block; object-fit: contain; }

  .sp-body { padding: 26px 32px 32px; text-align: center; }

  .sp-orn { display: flex; align-items: center; justify-content: center; gap: 8px; margin-bottom: 12px; }
  .sp-line { display: block; width: 40px; height: 1px; background: #c8922a; }
  .sp-line-short { width: 20px; }
  .sp-diamond { display: block; width: 7px; height: 7px; background: #c8922a; transform: rotate(45deg); flex-shrink: 0; }

  .sp-title {
    font-family: 'Cinzel', serif;
    font-size: 1.3rem; font-weight: 700; letter-spacing: .08em;
    color: #2e1a0e; margin-bottom: 12px; line-height: 1.25;
  }
  .sp-desc {
    font-family: 'EB Garamond', Georgia, serif;
    font-size: 1rem; color: #5a3a1a; line-height: 1.65; margin-bottom: 22px;
  }
  .sp-btn {
    display: inline-block;
    font-family: 'Cinzel', serif;
    font-size: .72rem; font-weight: 700; letter-spacing: .14em;
    color: #fdf6e9; background: #2e1a0e;
    padding: 13px 32px; border-radius: 3px; text-decoration: none;
    transition: background .22s, transform .15s;
  }
  .sp-btn:hover { background: #4a2c14; transform: translateY(-1px); }

  @media (max-width: 500px) {
    .sp-box { border-radius: 8px; }
    .sp-title { font-size: 1.1rem; }
    .sp-body { padding: 20px 20px 26px; }
  }
</style>

<script>
(function () {
  var DISPLAY_RULE = @json($popup->display_on);   // 'every_visit' | 'once_per_session' | 'once_per_day'
  var DELAY_MS     = {{ (int)$popup->delay_seconds * 1000 }};
  var POPUP_KEY    = 'spk_popup_{{ $popup->id }}';

  var overlay  = document.getElementById('sitePopupOverlay');
  var closeBtn = document.getElementById('spClose');
  var ctaBtn   = document.getElementById('spCta');

  /* ── STORAGE HELPERS ── */
  function safeGet(storage, key) {
    try { return storage.getItem(key); } catch(e) { return null; }
  }
  function safeSet(storage, key, val) {
    try { storage.setItem(key, val); } catch(e) {}
  }

  /* ── SHOULD WE SHOW? ── */
  function shouldShow() {
    if (DISPLAY_RULE === 'every_visit') return true;

    if (DISPLAY_RULE === 'once_per_session') {
      return !safeGet(sessionStorage, POPUP_KEY);
    }

    if (DISPLAY_RULE === 'once_per_day') {
      var stored = safeGet(localStorage, POPUP_KEY);
      if (!stored) return true;
      return new Date(stored).toDateString() !== new Date().toDateString();
    }

    return true;
  }

  function markShown() {
    if (DISPLAY_RULE === 'once_per_session') safeSet(sessionStorage, POPUP_KEY, '1');
    if (DISPLAY_RULE === 'once_per_day')     safeSet(localStorage,   POPUP_KEY, new Date().toISOString());
  }

  /* ── OPEN / CLOSE ── */
  function openPopup() {
    overlay.classList.add('sp-show');
    document.body.style.overflow = 'hidden';
    markShown();
    console.log('[Popup] Opened — rule:', DISPLAY_RULE);
  }

  function closePopup() {
    overlay.classList.remove('sp-show');
    document.body.style.overflow = '';
  }

  /* ── EVENTS ── */
  closeBtn.addEventListener('click', closePopup);
  overlay.addEventListener('click', function(e) {
    if (e.target === overlay) closePopup();
  });
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closePopup();
  });
  if (ctaBtn) {
    ctaBtn.addEventListener('click', function() { setTimeout(closePopup, 100); });
  }

  /* ── TRIGGER ── */
  if (shouldShow()) {
    if (document.readyState === 'complete') {
      setTimeout(openPopup, DELAY_MS || 800);
    } else {
      window.addEventListener('load', function() {
        setTimeout(openPopup, DELAY_MS || 800);
      });
    }
  } else {
    console.log('[Popup] Skipped — already shown (rule: ' + DISPLAY_RULE + ')');
  }
})();
</script>
@else
{{-- popup is null — uncomment below to debug --}}
{{-- <script>console.warn('[Popup] No active popup found from database.');</script> --}}
@endif