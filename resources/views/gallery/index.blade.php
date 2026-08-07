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

  

 <section id="sec-gallery" class="page-section">
  <h2 class="section-title"><span class="orn"></span> GALLERY <span class="orn"></span></h2>

  <div class="gallery-filters">
    <button class="gal-filter active" data-filter="all">ALL</button>
    <button class="gal-filter" data-filter="food">FOOD</button>
    <button class="gal-filter" data-filter="ambience">AMBIENCE</button>
    <button class="gal-filter" data-filter="events">EVENTS</button>
  </div>

  <div class="gallery-grid">
    <div class="gal-item wide" data-cat="food" data-caption="Kerala Fish Curry">
      <div class="gal-photo gp-c" style="height:180px;">🍛</div>
      <div class="gal-overlay"><span class="gal-caption">Kerala Fish Curry</span></div>
    </div>
    <div class="gal-item tall" data-cat="ambience" data-caption="Restaurant Interior">
      <div class="gal-photo gp-a" style="height:370px;">🕯️</div>
      <div class="gal-overlay"><span class="gal-caption">Restaurant Interior</span></div>
    </div>
    <div class="gal-item" data-cat="food" data-caption="Malabar Biryani">
      <div class="gal-photo gp-b">🍚</div>
      <div class="gal-overlay"><span class="gal-caption">Malabar Biryani</span></div>
    </div>
    <div class="gal-item" data-cat="food" data-caption="Appam & Stew">
      <div class="gal-photo gp-e">🫓</div>
      <div class="gal-overlay"><span class="gal-caption">Appam & Stew</span></div>
    </div>
    <div class="gal-item wide" data-cat="events" data-caption="Kerala Sadhya Feast">
      <div class="gal-photo gp-e" style="height:180px;">🌿</div>
      <div class="gal-overlay"><span class="gal-caption">Kerala Sadhya Feast</span></div>
    </div>
    <div class="gal-item" data-cat="ambience" data-caption="Spice Collection">
      <div class="gal-photo gp-f">🌶️</div>
      <div class="gal-overlay"><span class="gal-caption">Spice Collection</span></div>
    </div>
    <div class="gal-item" data-cat="ambience" data-caption="Kerala Backwaters">
      <div class="gal-photo gp-g">⛵</div>
      <div class="gal-overlay"><span class="gal-caption">Kerala Backwaters</span></div>
    </div>
    <div class="gal-item" data-cat="events" data-caption="Kathakali Night">
      <div class="gal-photo gp-h">🎭</div>
      <div class="gal-overlay"><span class="gal-caption">Kathakali Night</span></div>
    </div>
  </div>
</section>

      
</x-guest-layout>
<script>
/* ── GALLERY FILTER ── */
document.querySelectorAll('.gal-filter').forEach(btn => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('.gal-filter').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    const filter = btn.dataset.filter;
    document.querySelectorAll('.gal-item').forEach(item => {
      item.style.display = (filter === 'all' || item.dataset.cat === filter) ? '' : 'none';
    });
  });
});

/* ── GALLERY LIGHTBOX ── */
const lightbox        = document.getElementById('lightbox');
const lightboxImg     = document.getElementById('lightboxImg');
const lightboxCaption = document.getElementById('lightboxCaption');
document.querySelectorAll('.gal-item').forEach(item => {
  item.addEventListener('click', () => {
    const photo = item.querySelector('.gal-photo').cloneNode(true);
    photo.style.fontSize = '80px';
    photo.style.width    = '100%';
    lightboxImg.innerHTML = '';
    lightboxImg.appendChild(photo);
    lightboxCaption.textContent = item.dataset.caption || '';
    lightbox.classList.add('open');
    document.body.style.overflow = 'hidden';
  });
});
document.getElementById('lightboxClose').addEventListener('click', () => { lightbox.classList.remove('open'); document.body.style.overflow=''; });
lightbox.addEventListener('click', e => { if (e.target === lightbox) { lightbox.classList.remove('open'); document.body.style.overflow=''; } });

	</script>