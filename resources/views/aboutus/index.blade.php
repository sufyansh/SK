<x-guest-layout>

<section class="hero">
        <div class="damask-bg"></div>

        <!-- Corner ornaments -->
        <div class="corner corner-tl">
          <svg viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M4 4 L4 36 Q4 4 36 4Z" fill="none" stroke="#b07830" stroke-width="1.5" opacity=".55"/>
            <path d="M4 4 L30 4 Q4 4 4 30Z" fill="none" stroke="#b07830" stroke-width="1" opacity=".4"/>
            <circle cx="4" cy="4" r="3" fill="#c8922a" opacity=".6"/>
            <path d="M14 4 Q4 4 4 14" stroke="#c8922a" stroke-width="1.2" fill="none" opacity=".5"/>
            <path d="M24 4 Q4 4 4 24" stroke="#c8922a" stroke-width=".8" fill="none" opacity=".35"/>
            <path d="M4 4 L22 4 L4 22Z" fill="none" stroke="#b07830" stroke-width=".7" opacity=".3"/>
          </svg>
        </div>
        <div class="corner corner-tr"></div>
        <div class="corner corner-bl"></div>
        <div class="corner corner-br"></div>

        <!-- ── NAVBAR ── -->
        <nav class="navbar">
          <div class="brand">
            <!-- logo SVG (Kathakali face simplified) -->
           <img class="brand-logo"  src="{{ asset('zendo_assets/images/logo.png') }}" alt="Spices Kerala Logo" />
            <div class="brand-name">SPICES KERALA</div>
            <div class="brand-sub"><span>RISTORANTE INDIANO</span></div>
          </div>

          <ul class="nav-links">
            <li><a href="/" class="active">HOME</a></li>
            <li><a href="/about">ABOUT US</a></li>
            <li><a href="/menus">MENU</a></li>
            <li><a href="/gallery">GALLERY</a></li>
            <li><a href="/reservations/step-one">RESERVATION</a></li>
            <li><a href="/contact">CONTACT</a></li>
          </ul>

          <a href="/reservations/step-one" class="book-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="4" width="18" height="17" rx="2"/>
              <line x1="3"  y1="9"  x2="21" y2="9"/>
              <line x1="8"  y1="2"  x2="8"  y2="6" stroke-linecap="round"/>
              <line x1="16" y1="2"  x2="16" y2="6" stroke-linecap="round"/>
            </svg>
            BOOK A TABLE
          </a>

          <!-- Hamburger (mobile only) -->
          <button class="hamburger" id="hamburger" aria-label="Open menu" aria-expanded="false">
            <span></span><span></span><span></span>
          </button>
        </nav>

        <!-- Mobile backdrop -->
        <!-- <div class="menu-overlay" id="menuOverlay"></div> -->

        <!-- Mobile drawer -->
        <div class="mobile-menu" id="mobileMenu" role="dialog" aria-label="Navigation menu">
          <div class="mobile-menu-header">
            <span class="mobile-menu-brand">SPICES KERALA</span>
            <button class="mobile-close" id="mobileClose" aria-label="Close menu">✕</button>
          </div>
          <ul class="mobile-nav-links" id="mobileNavLinks">
            <li><a href="/" class="active" data-page="home">HOME</a></li>
            <li><a href="/menus" data-page="menu">MENU</a></li>
            <li><a href="#" data-page="gallery">GALLERY</a></li>
            <li><a href="/reservations/step-one" data-page="reservation">RESERVATION</a></li>
            <li><a href="/contact" data-page="contact">CONTACT</a></li>
          </ul>
          <a href="/reservations/step-one" class="mobile-book-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="4" width="18" height="17" rx="2"/>
              <line x1="3" y1="9" x2="21" y2="9"/>
              <line x1="8" y1="2" x2="8" y2="6" stroke-linecap="round"/>
              <line x1="16" y1="2" x2="16" y2="6" stroke-linecap="round"/>
            </svg>
            BOOK A TABLE
          </a>
        </div>

        <div class="nav-divider"></div>

  

  <section id="sec-about" class="page-section">
  <h2 class="section-title"><span class="orn"></span> ABOUT US <span class="orn"></span></h2>
  <div class="about-grid">
    <div style="position:relative;">
      <div class="about-img-box">
        <svg viewBox="0 0 480 360" xmlns="http://www.w3.org/2000/svg">
          <defs>
            <linearGradient id="skyG" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#1a3a55"/><stop offset="100%" stop-color="#3a6a40"/></linearGradient>
            <linearGradient id="watG" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="#2a4a60"/><stop offset="100%" stop-color="#1a3040"/></linearGradient>
          </defs>
          <rect width="480" height="360" fill="url(#skyG)"/>
          <ellipse cx="70" cy="140" rx="55" ry="75" fill="#1a5025" opacity=".9"/>
          <ellipse cx="160" cy="120" rx="50" ry="85" fill="#1e5a28" opacity=".95"/>
          <ellipse cx="240" cy="130" rx="60" ry="80" fill="#1a4820" opacity=".85"/>
          <ellipse cx="340" cy="115" rx="55" ry="88" fill="#1e5228" opacity=".9"/>
          <ellipse cx="430" cy="132" rx="52" ry="75" fill="#1a4a22" opacity=".85"/>
          <line x1="160" y1="120" x2="158" y2="200" stroke="#5a3010" stroke-width="3"/>
          <ellipse cx="160" cy="120" rx="30" ry="13" fill="#2a7030" transform="rotate(-20 160 120)"/>
          <ellipse cx="160" cy="120" rx="30" ry="13" fill="#2a7030" transform="rotate(20 160 120)"/>
          <line x1="340" y1="112" x2="338" y2="200" stroke="#5a3010" stroke-width="3"/>
          <ellipse cx="340" cy="112" rx="30" ry="13" fill="#2a7030" transform="rotate(-25 340 112)"/>
          <ellipse cx="340" cy="112" rx="30" ry="13" fill="#2a7030" transform="rotate(15 340 112)"/>
          <rect x="0" y="200" width="480" height="160" fill="url(#watG)"/>
          <line x1="30" y1="218" x2="120" y2="218" stroke="#4a7a90" stroke-width="1.2" opacity=".5"/>
          <line x1="180" y1="228" x2="300" y2="228" stroke="#4a7a90" stroke-width="1" opacity=".4"/>
          <rect x="110" y="205" width="260" height="55" rx="4" fill="#6a3810"/>
          <rect x="125" y="185" width="225" height="28" rx="3" fill="#8a5020"/>
          <ellipse cx="240" cy="185" rx="115" ry="22" fill="#7a4518"/>
          <rect x="140" y="192" width="22" height="14" rx="2" fill="#c8b080" opacity=".7"/>
          <rect x="175" y="192" width="22" height="14" rx="2" fill="#c8b080" opacity=".7"/>
          <rect x="280" y="192" width="22" height="14" rx="2" fill="#c8b080" opacity=".7"/>
          <rect x="315" y="192" width="22" height="14" rx="2" fill="#c8b080" opacity=".7"/>
          <circle cx="60" cy="280" r="40" fill="#c04010" opacity=".7"/>
          <circle cx="38" cy="260" r="30" fill="#d08020" opacity=".65"/>
          <circle cx="82" cy="295" r="26" fill="#206020" opacity=".6"/>
          <ellipse cx="60" cy="272" rx="34" ry="11" fill="#e06820" opacity=".85"/>
          <rect width="480" height="360" fill="url(#vigA)" opacity=".2"/>
          <defs><radialGradient id="vigA" cx="50%" cy="50%" r="70%"><stop offset="0%" stop-color="transparent"/><stop offset="100%" stop-color="#0a0500"/></radialGradient></defs>
        </svg>
      </div>
      <div class="about-badge">EST.<span>2010</span></div>
    </div>

    <div class="about-content">
      <h3 class="about-heading">Our Kerala Story</h3>
      <div class="about-divider"></div>
      <p class="about-para">At Spices Kerala, we bring centuries-old recipes from the beautiful land of Kerala to your table. Our chefs use authentic spices, fresh ingredients and traditional cooking methods to create dishes that are rich in flavor and tradition.</p>
      <p class="about-para">Every dish we serve carries the soul of Kerala — from the coastal fish curries of Kozhikode to the vegetarian feasts of Thrissur. We believe food is not just nourishment; it is heritage, memory, and love.</p>

      <div class="about-stats">
        <div class="stat-box"><div class="stat-num">15+</div><div class="stat-label">YEARS OF LEGACY</div></div>
        <div class="stat-box"><div class="stat-num">80+</div><div class="stat-label">MENU ITEMS</div></div>
        <div class="stat-box"><div class="stat-num">50K+</div><div class="stat-label">HAPPY GUESTS</div></div>
      </div>

      <div class="about-features">
        <div class="feat-row">
          <div class="feat-icon">
            <svg viewBox="0 0 24 24" fill="none"><path d="M12 3C6 6 4 13 6 20c4-5 8-9 15-11C16 15 14 18 13 22c0 0 10-5 10-14C23 8 17 3 12 3Z" fill="#c8922a" opacity=".85"/></svg>
          </div>
          <div><div class="feat-title">AUTHENTIC RECIPES</div><div class="feat-sub">Sourced from the heart of Kerala</div></div>
        </div>
        <div class="feat-row">
          <div class="feat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="#c8922a" stroke-width="1.8"><path d="M12 2C8 2 5 5 5 9c0 5 7 13 7 13s7-8 7-13c0-4-3-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg>
          </div>
          <div><div class="feat-title">FRESH INGREDIENTS</div><div class="feat-sub">Carefully selected every morning</div></div>
        </div>
        <div class="feat-row">
          <div class="feat-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="#c8922a" stroke-width="1.8"><circle cx="12" cy="8" r="5"/><rect x="7" y="14" width="10" height="7" rx="1"/><line x1="7" y1="19" x2="17" y2="19"/></svg>
          </div>
          <div><div class="feat-title">EXPERT CHEFS</div><div class="feat-sub">Tradition and passion in every plate</div></div>
        </div>
      </div>
    </div>
  </div>
</section>
      
</x-guest-layout>
<script>
function contactSubmit() {
  const name    = document.getElementById('con-name').value.trim();
  const email   = document.getElementById('con-email').value.trim();
  const message = document.getElementById('con-message').value.trim();
  if (!name || !email || !message) { alert('Please fill in your name, email, and message.'); return; }
  document.getElementById('contact-form-wrap').style.display = 'none';
  document.getElementById('con-success').style.display = 'block';
}
function conReset() {
  document.getElementById('contact-form-wrap').style.display = 'block';
  document.getElementById('con-success').style.display = 'none';
  document.getElementById('con-name').value    = '';
  document.getElementById('con-email').value   = '';
  document.getElementById('con-phone').value   = '';
  document.getElementById('con-message').value = '';
}
	</script>