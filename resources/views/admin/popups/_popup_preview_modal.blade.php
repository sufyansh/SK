{{-- resources/views/admin/popups/_popup_preview_modal.blade.php --}}
{{-- Live preview modal (admin only) --}}
<div id="popupPreviewOverlay" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,.65); z-index:9999; align-items:center; justify-content:center;">
  <div id="popupPreviewBox" style="position:relative; background:#fdf6e9; border:2px solid #c8922a; border-radius:10px; max-width:500px; width:92%; overflow:hidden; box-shadow:0 20px 60px rgba(0,0,0,.4);">
    <button onclick="document.getElementById('popupPreviewOverlay').style.display='none'"
            style="position:absolute;top:10px;right:12px;background:rgba(0,0,0,.5);border:none;color:#fff;width:30px;height:30px;border-radius:50%;cursor:pointer;font-size:1rem;z-index:2;">✕</button>
    <div id="previewImgWrap"></div>
    <div style="padding:24px 28px 28px;">
      <h3 id="previewTitle" style="font-family:'Cinzel',serif;font-size:1.2rem;color:#2e1a0e;margin-bottom:10px;"></h3>
      <p  id="previewDesc"  style="font-size:.95rem;color:#5a3a1a;line-height:1.65;margin-bottom:20px;"></p>
      <div id="previewBtnWrap"></div>
    </div>
  </div>
</div>
