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
        <div class="menu-overlay" id="menuOverlay"></div>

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

  

   <section id="sec-contact" class="page-section">
  <h2 class="section-title"><span class="orn"></span> CONTACT US <span class="orn"></span></h2>

  <div class="contact-grid">
    <!-- Info -->
    <div class="contact-info">
      <div class="contact-info-box">
        <h4>GET IN TOUCH</h4>
        <div class="contact-row"><span class="c-icon">📍</span><span class="c-text">123 Spice Street, Flavor City,<br>California, USA – 90001</span></div>
        <div class="contact-row"><span class="c-icon">📞</span><span class="c-text">+1 (555) 123-4567</span></div>
        <div class="contact-row"><span class="c-icon">✉️</span><span class="c-text">info@spiceskerala.com</span></div>
        <div class="contact-row"><span class="c-icon">🌐</span><span class="c-text">www.spiceskerala.com</span></div>
      </div>
      <div class="contact-info-box">
        <h4>OPENING HOURS</h4>
        <div class="contact-row" style="justify-content:space-between;"><span class="c-text" style="font-weight:600;color:var(--brown-text);">Mon – Thu</span><span class="c-text">11:30 AM – 10:30 PM</span></div>
        <div class="contact-row" style="justify-content:space-between;"><span class="c-text" style="font-weight:600;color:var(--brown-text);">Fri – Sat</span><span class="c-text">11:30 AM – 11:00 PM</span></div>
        <div class="contact-row" style="justify-content:space-between;"><span class="c-text" style="font-weight:600;color:var(--brown-text);">Sunday</span><span class="c-text">11:30 AM – 10:00 PM</span></div>
        <p style="font-size:.82rem;color:var(--gold);margin-top:8px;font-style:italic;">We are open all days</p>
      </div>
      <div class="contact-info-box">
        <h4>FIND US</h4>
        <div class="map-box">
          <svg viewBox="0 0 320 140" xmlns="http://www.w3.org/2000/svg">
            <rect width="320" height="140" fill="#e8e2d4"/>
            <line x1="0" y1="45" x2="320" y2="45" stroke="#fff" stroke-width="7"/>
            <line x1="0" y1="90" x2="320" y2="90" stroke="#fff" stroke-width="5"/>
            <line x1="80" y1="0" x2="80" y2="140" stroke="#fff" stroke-width="6"/>
            <line x1="190" y1="0" x2="190" y2="140" stroke="#fff" stroke-width="5"/>
            <line x1="260" y1="0" x2="260" y2="140" stroke="#fff" stroke-width="4"/>
            <rect x="0" y="0" width="74" height="38" fill="#d4c9b0" rx="1"/>
            <rect x="88" y="0" width="96" height="38" fill="#d4c9b0" rx="1"/>
            <rect x="198" y="0" width="56" height="38" fill="#d4c9b0" rx="1"/>
            <rect x="0" y="52" width="74" height="30" fill="#d4c9b0" rx="1"/>
            <rect x="88" y="52" width="96" height="30" fill="#d4c9b0" rx="1"/>
            <rect x="198" y="52" width="56" height="30" fill="#d4c9b0" rx="1"/>
            <rect x="0" y="98" width="74" height="42" fill="#d4c9b0" rx="1"/>
            <rect x="88" y="98" width="96" height="42" fill="#d4c9b0" rx="1"/>
            <rect x="198" y="98" width="56" height="42" fill="#d4c9b0" rx="1"/>
            <circle cx="190" cy="45" r="12" fill="#c8922a" opacity=".9"/>
            <circle cx="190" cy="45" r="6" fill="#fff"/>
            <line x1="190" y1="57" x2="190" y2="68" stroke="#c8922a" stroke-width="3" stroke-linecap="round"/>
          </svg>
        </div>
      </div>
    </div>

    <!-- Contact Form -->
    <div class="form-container" style="margin:0;">
      <h3 class="form-heading">Send a Message</h3>
      <p class="form-sub">We'd love to hear from you</p>
      <div class="form-divider"></div>

      <div id="contact-form-wrap">
        <div class="form-grid">
          <div class="form-group">
            <label class="form-label">YOUR NAME *</label>
            <input type="text" class="form-input" id="con-name" placeholder="Jane Smith"/>
          </div>
          <div class="form-group">
            <label class="form-label">EMAIL *</label>
            <input type="email" class="form-input" id="con-email" placeholder="jane@example.com"/>
          </div>
          <div class="form-group">
            <label class="form-label">PHONE</label>
            <input type="tel" class="form-input" id="con-phone" placeholder="+1 555 000 0000"/>
          </div>
          <div class="form-group">
            <label class="form-label">SUBJECT *</label>
            <select class="form-select" id="con-subject">
              <option>General Inquiry</option>
              <option>Reservation</option>
              <option>Feedback</option>
              <option>Catering / Events</option>
              <option>Other</option>
            </select>
          </div>
          <div class="form-group full">
            <label class="form-label">MESSAGE *</label>
            <textarea class="form-textarea" id="con-message" style="min-height:120px;" placeholder="Write your message here…"></textarea>
          </div>
        </div>
        <button class="form-submit" onclick="contactSubmit()">
          <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
          SEND MESSAGE
        </button>
      </div>

      <div class="success-box" id="con-success">
        <div class="success-icon">📬</div>
        <h3>Message Sent!</h3>
        <p>Thank you for reaching out. We'll get back to you within 24 hours.</p>
        <button class="form-submit" style="margin:20px auto 0;display:inline-flex;" onclick="conReset()">SEND ANOTHER MESSAGE</button>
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