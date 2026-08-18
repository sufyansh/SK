<x-guest-layout>
  <x-site-popup />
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
             <li><a href="/" class="active" data-page="home">HOME</a></li>
            <li><a href="#about" data-page="about">ABOUT US</a></li>
            <li><a href="/menus" data-page="menu">MENU</a></li>
            <li><a href="#gallery" data-page="gallery">GALLERY</a></li>
            <li><a href="/reservations/step-one" data-page="reservation">RESERVATION</a></li>
            <li><a href="#contact" data-page="contact">CONTACT</a></li>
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
            <li><a href="/#about" data-page="about">ABOUT US</a></li>
            <li><a href="/menus" data-page="menu">MENU</a></li>
            <li><a href="/#gallery" data-page="gallery">GALLERY</a></li>
            <li><a href="/reservations/step-one" data-page="reservation">RESERVATION</a></li>
            <li><a href="/#contact" data-page="contact">CONTACT</a></li>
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

          <!-- ── HERO BODY ── -->
          <div class="hero-body" id="hero-body">

            <!-- LEFT -->
            <div class="hero-left">
              <p class="hero-subheading">AUTHENTIC SOUTH INDIAN RESTAURANT</p>
              <h1 class="hero-heading">Taste the Soul<br>of Kerala</h1>
              <div class="hero-orn">
                <div class="hero-orn-line"></div>
                <div class="hero-orn-diamond"></div>
                <div class="hero-orn-line" style="width:20px"></div>
              </div>
              <p class="hero-desc">Experience the rich heritage of Kerala through traditional recipes, aromatic spices and warm hospitality.</p>
              <div class="hero-btns">
                <a href="/menus" class="btn-primary">
                  <!-- leaf icon -->
                  <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 3C6 6 4 13 6 20c4-5 8-9 15-11C16 15 14 18 13 22c0 0 10-5 10-14C23 8 17 3 12 3Z"/></svg>
                  VIEW MENU
                </a>
                <a href="/reservations/step-one" class="btn-outline">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="4" width="18" height="17" rx="2"/>
                    <line x1="3"  y1="9"  x2="21" y2="9"/>
                    <line x1="8"  y1="2"  x2="8"  y2="6" stroke-linecap="round"/>
                    <line x1="16" y1="2"  x2="16" y2="6" stroke-linecap="round"/>
                  </svg>
                  BOOK A TABLE
                </a>
              </div>
            </div>

            <!-- RIGHT — Kerala illustration -->
            <div class="hero-right">
              <div class="hero-oval"></div>

              <div class="hero-illustration">
                          <img class="hero-art"  src="{{ asset('zendo_assets/images/logo.png') }}" alt="Spices Kerala Logo" />

              </div>
            </div>

          </div>
        <!-- /hero-body -->


        
    </section>




		<!-- ══════════ SIGNATURE DISHES ══════════ -->
		<section class="dishes-section">
			<h2 class="section-title">
			<span class="orn"></span>
			SIGNATURE DISHES
			<span class="orn"></span>
			</h2>

			<div class="carousel-wrapper">
			<button class="nav-btn" aria-label="Previous">&#8249;</button>

			<div class="dishes-track">
				@foreach ($specials as $menu)
					<div class="dish-card">
						<div class="dish-img-wrap">
							<img src="{{ Storage::url($menu->image) }}"  alt="Kerala Fish Curry" class="dish-photo" style="object-fit: cover; padding: 30px; "/>
						</div>
						<div class="dish-info">
							<p class="dish-name">{{ $menu->name }}</p>
							<p class="dish-desc">{{ $menu->description }}</p>
							<p class="dish-price">${{ $menu->price }}</p>
						</div>
					</div>
				@endforeach

				

			</div>

			<button class="nav-btn" aria-label="Next">&#8250;</button>
			</div>
		</section>

		<!-- ══════════ ABOUT ══════════ -->
		<section class="about-section" id="about">

			<!-- Left: Kerala scenic image -->
			<div class="about-image">
          <img src="{{ asset('zendo_assets/images/about-us.jpeg') }}" alt="About Us" class="about-img">
      </div>

			<!-- Middle: About text -->
			<div class="about-text">
			<h3 class="about-heading">ABOUT SPICES KERALA</h3>
			<div class="about-divider"></div>
			<p class="about-para">
				At Spices Kerala, we bring centuries-old recipes from the beautiful land of Kerala to your table. Our chefs use authentic spices, fresh ingredients and traditional cooking methods to create dishes that are rich in flavor and tradition.
			</p>
			<!-- <a href="/about" class="read-more-btn">READ MORE</a> -->
			</div>

			<!-- Right: Features -->
			<div class="about-features">

			<div class="feature-row">
				<div class="feat-icon-box">
				<!-- scroll / recipe icon -->
				<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M6 4h12a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z" stroke="#c8922a" stroke-width="1.5"/>
					<line x1="8" y1="9"  x2="16" y2="9"  stroke="#c8922a" stroke-width="1.5" stroke-linecap="round"/>
					<line x1="8" y1="13" x2="16" y2="13" stroke="#c8922a" stroke-width="1.5" stroke-linecap="round"/>
					<line x1="8" y1="17" x2="12" y2="17" stroke="#c8922a" stroke-width="1.5" stroke-linecap="round"/>
				</svg>
				</div>
				<div class="feat-text">
				<p class="feat-title">AUTHENTIC RECIPES</p>
				<p class="feat-sub">From the heart of Kerala</p>
				</div>
			</div>

			<div class="feature-row">
				<div class="feat-icon-box">
				<!-- leaf / ingredient icon -->
				<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M12 3 C5 6 3 13 5 20 C9 15 13 11 20 9 C15 15 13 18 12 22 C12 22 21 17 21 8 C21 8 16 3 12 3Z" fill="#c8922a" opacity=".85"/>
					<line x1="12" y1="5" x2="12" y2="21" stroke="#e8b84b" stroke-width="1" stroke-linecap="round" opacity=".7"/>
				</svg>
				</div>
				<div class="feat-text">
				<p class="feat-title">FRESH INGREDIENTS</p>
				<p class="feat-sub">Carefully selected everyday</p>
				</div>
			</div>

			<div class="feature-row">
				<div class="feat-icon-box">
				<!-- chef hat icon -->
				<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<circle cx="12" cy="9" r="6" stroke="#c8922a" stroke-width="1.5"/>
					<rect x="7" y="14" width="10" height="6" rx="1" stroke="#c8922a" stroke-width="1.5"/>
					<line x1="7" y1="19" x2="17" y2="19" stroke="#c8922a" stroke-width="1.5"/>
				</svg>
				</div>
				<div class="feat-text">
				<p class="feat-title">TRADITIONAL COOKING</p>
				<p class="feat-sub">Prepared with love and care</p>
				</div>
			</div>

			<div class="feature-row">
				<div class="feat-icon-box">
				<!-- heart icon -->
				<svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
					<path d="M12 21 C12 21 3 15 3 9 A5 5 0 0 1 12 7 A5 5 0 0 1 21 9 C21 15 12 21 12 21Z" fill="#c8922a" opacity=".8" stroke="#c8922a" stroke-width="1"/>
				</svg>
				</div>
				<div class="feat-text">
				<p class="feat-title">WARM HOSPITALITY</p>
				<p class="feat-sub">Making you feel at home</p>
				</div>
			</div>

			</div>
		</section>

	</div>
  <!-- ═══ TOP PANEL ═══════════════════════════════════════════ -->
  <section class="top-panel">
    <h2 class="section-title">
      <span class="orn"></span>
      THE ESSENCE OF OUR SPICES
      <span class="orn"></span>
    </h2>

    <div class="spices-grid">

      <div class="spice-item">
        <div class="spice-icon">
          <img src="{{ asset('zendo_assets/images/blackpepper.png') }}"  alt="Jar emoji" />
        </div>
        <div class="spice-info">
          <p class="spice-name">BLACK PEPPER</p>
          <p class="spice-desc">Known as the King of Spices. Adds bold flavor and aroma.</p>
        </div>
      </div>

      <div class="spice-item">
        <div class="spice-icon">
          <img src="{{ asset('zendo_assets/images/cardamom.png') }}"  alt="Jar emoji" />
        </div>
        <div class="spice-info">
          <p class="spice-name">CARDAMOM</p>
          <p class="spice-desc">The Queen of Spices. Sweet, strong and aromatic.</p>
        </div>
      </div>

      <div class="spice-item">
        <div class="spice-icon">
          <img src="{{ asset('zendo_assets/images/cinnamon.png') }}"  alt="Jar emoji" />
          </div>
        <div class="spice-info">
          <p class="spice-name">CINNAMON</p>
          <p class="spice-desc">Warm and sweet. Perfect for rich flavors.</p>
        </div>
      </div>

      <div class="spice-item">
        <div class="spice-icon">
          <img src="{{ asset('zendo_assets/images/clove.png') }}"  alt="Jar emoji" />
        </div>
        <div class="spice-info">
          <p class="spice-name">CLOVES</p>
          <p class="spice-desc">Small in size but rich in taste.</p>
        </div>
      </div>

      <div class="spice-item">
        <div class="spice-icon">
          <img src="{{ asset('zendo_assets/images/turmeric.png') }}"  alt="Jar emoji" />
        </div>
        <div class="spice-info">
          <p class="spice-name">TURMERIC</p>
          <p class="spice-desc">The golden spice full of goodness.</p>
        </div>
      </div>

    </div>
  </section>

  <!-- ═══ BOTTOM PANEL ════════════════════════════════════════ -->
  <section class="bottom-panel">
    <h2 class="section-title">
      <span class="orn"></span>
      WHY CHOOSE SPICES KERALA
      <span class="orn"></span>
    </h2>

    <div class="features-grid">

      <div class="feature-item">
        <!-- Leaf icon -->
        <div class="feat-svg">
          <svg viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M25 5 C10 10 5 25 8 40 C15 30 22 22 38 18 C30 28 26 36 24 45 C24 45 40 35 42 15 C42 15 30 5 25 5Z" fill="#c8922a" opacity=".9"/>
            <line x1="25" y1="8" x2="24" y2="44" stroke="#e8b84b" stroke-width="1.2" stroke-linecap="round"/>
          </svg>
        </div>
        <p class="feature-name">AUTHENTIC TASTE</p>
        <p class="feature-desc">Experience the true flavors of South India.</p>
      </div>

      <div class="feature-item">
        <!-- Bowl icon -->
        <div class="feat-svg">
          <svg viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
            <ellipse cx="25" cy="30" rx="18" ry="10" fill="#c8922a" opacity=".85"/>
            <path d="M7 30 Q7 44 25 44 Q43 44 43 30" fill="#e8b84b" opacity=".5"/>
            <path d="M18 20 Q20 14 25 16 Q30 18 28 12" stroke="#c8922a" stroke-width="2" stroke-linecap="round" fill="none"/>
            <path d="M22 22 Q23 17 25 19" stroke="#e8b84b" stroke-width="1.5" stroke-linecap="round" fill="none"/>
          </svg>
        </div>
        <p class="feature-name">PREMIUM INGREDIENTS</p>
        <p class="feature-desc">We use the freshest and finest ingredients.</p>
      </div>

      <div class="feature-item">
        <!-- Chef hat -->
        <div class="feat-svg">
          <svg viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="25" cy="18" r="12" fill="#c8922a" opacity=".8"/>
            <rect x="15" y="28" width="20" height="12" rx="2" fill="#e8b84b" opacity=".7"/>
            <rect x="13" y="38" width="24" height="4" rx="2" fill="#c8922a"/>
            <circle cx="18" cy="18" r="6" fill="#f5ead6" opacity=".2"/>
          </svg>
        </div>
        <p class="feature-name">EXPERT CHEFS</p>
        <p class="feature-desc">Our chefs bring tradition and passion to your plate.</p>
      </div>

      <div class="feature-item">
        <!-- House icon -->
        <div class="feat-svg">
          <svg viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
            <polygon points="25,6 44,24 6,24" fill="#c8922a" opacity=".85"/>
            <rect x="12" y="23" width="26" height="20" rx="1" fill="#e8b84b" opacity=".7"/>
            <circle cx="18" cy="32" r="4" fill="#2e1a0e" opacity=".5"/>
            <circle cx="32" cy="32" r="4" fill="#2e1a0e" opacity=".5"/>
            <rect x="21" y="34" width="8" height="9" rx="1" fill="#2e1a0e" opacity=".45"/>
          </svg>
        </div>
        <p class="feature-name">COZY AMBIENCE</p>
        <p class="feature-desc">A perfect place for family and friends.</p>
      </div>

      <div class="feature-item">
        <!-- Serving cloche -->
        <div class="feat-svg">
          <svg viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
            <ellipse cx="25" cy="38" rx="18" ry="4" fill="#c8922a" opacity=".6"/>
            <path d="M7 34 Q7 16 25 16 Q43 16 43 34Z" fill="#c8922a" opacity=".85"/>
            <rect x="10" y="34" width="30" height="4" rx="2" fill="#e8b84b" opacity=".9"/>
            <line x1="25" y1="16" x2="25" y2="10" stroke="#e8b84b" stroke-width="2" stroke-linecap="round"/>
            <circle cx="25" cy="9" r="3" fill="#e8b84b"/>
          </svg>
        </div>
        <p class="feature-name">GREAT SERVICE</p>
        <p class="feature-desc">We serve with a smile and care.</p>
      </div>

    </div>
  </section>


  <!-- ══════════ GALLERY ══════════ -->
  <section class="gallery-section" id="gallery">
    <h2 class="section-title">
      <span class="orn"></span>
      GALLERY
      <span class="orn"></span>
    </h2>

    <div class="gallery-grid">
      <div class="gallery-item">
        <img src="{{ asset('zendo_assets/images/mangolessi.jpeg') }}" alt="Restaurant interior">
      </div>
      <div class="gallery-item">
        <img src="{{ asset('zendo_assets/images/table.png') }}" alt="Roti bread">
      </div>
      <div class="gallery-item">
        <img src="{{ asset('zendo_assets/images/customer.jpeg') }}" alt="Curry dish">
      </div>
      <div class="gallery-item">
        <img src="{{ asset('zendo_assets/images/dining.jpeg') }}" alt="Dining area">
      </div>
      <div class="gallery-item">
        <img src="{{ asset('zendo_assets/images/date.jpeg') }}" alt="Banana leaf meal">
      </div>
    </div>
  </section>

  <!-- ══════════ TESTIMONIALS ══════════ -->
  <section class="testimonials-section">
    <h2 class="section-title">
      <span class="orn"></span>
      WHAT OUR GUESTS SAY
      <span class="orn"></span>
    </h2>

    <div class="testimonials-wrapper">
      <button class="nav-btn" id="tPrev">&#8249;</button>

      <div class="testimonials-track" id="tTrack">

        <div class="testimonial-card">
          <span class="quote-mark">"</span>
          <p class="testimonial-text">The best Kerala food I've ever had outside of India! Authentic, flavorful and simply amazing.</p>
          <p class="testimonial-author">– Sarah M.</p>
        </div>

        <div class="testimonial-card">
          <span class="quote-mark">"</span>
          <p class="testimonial-text">A wonderful experience! The ambience, food and service were beyond excellent.</p>
          <p class="testimonial-author">– James T.</p>
        </div>

        <div class="testimonial-card">
          <span class="quote-mark">"</span>
          <p class="testimonial-text">Every dish is a masterpiece. Highly recommended for everyone who loves Indian cuisine.</p>
          <p class="testimonial-author">– Priya R.</p>
        </div>

        <div class="testimonial-card">
          <span class="quote-mark">"</span>
          <p class="testimonial-text">The fish curry and appam were absolutely divine. I felt like I was dining in Kerala itself!</p>
          <p class="testimonial-author">– David K.</p>
        </div>

      </div>

      <button class="nav-btn" id="tNext">&#8250;</button>
    </div>
  </section>

  <!-- ══════════ BOOKING ══════════ -->
  <section class="booking-section">
    <h2 class="booking-title">BOOK YOUR TABLE TODAY</h2>
    <p class="booking-subtitle">WE LOOK FORWARD TO SERVING YOU</p>
    <a href="/reservations/step-one" class="reserve-btn">
      <!-- calendar icon -->
      <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <rect x="3" y="4" width="18" height="17" rx="2" stroke="currentColor" stroke-width="1.8"/>
        <line x1="3"  y1="9"  x2="21" y2="9"  stroke="currentColor" stroke-width="1.8"/>
        <line x1="8"  y1="2"  x2="8"  y2="6"  stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        <line x1="16" y1="2"  x2="16" y2="6"  stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
        <rect x="7"  y="13" width="3" height="3" rx=".5" fill="currentColor"/>
        <rect x="11" y="13" width="3" height="3" rx=".5" fill="currentColor"/>
      </svg>
      RESERVE NOW
    </a>
  </section>

  <!-- ══════════ FOOTER ══════════ -->
  <footer class="footer">
    <div class="footer-grid"  id="contact">

      <!-- Brand -->
      <div class="footer-brand">
        <div class="brand-logo">
           <div class="brand">
              <!-- logo SVG (Kathakali face simplified) -->
            <img class="brand-logo"  src="{{ asset('zendo_assets/images/logo.png') }}" alt="Spices Kerala Logo" />
              <div class="brand-name">SPICES KERALA</div>
              <!-- <div class="brand-sub"><span>RISTORANTE INDIANO</span></div> -->
            </div>
        </div>
        <div class="brand-divider"></div>
        <p class="brand-desc">Authentic South Indian Restaurant<br>Bringing the flavors of Kerala<br>to your table.</p>
        <div class="social-row">
          <a href="https://www.facebook.com/profile.php?id=61575596603171" class="social-btn" title="Facebook">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
          </a>
          <a href="https://www.instagram.com/spiceskerala2025" class="social-btn" title="Instagram">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
          </a>
          <a href="https://spiceskeralaristoranteindiano.com" class="social-btn" title="Google">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M12 11h8.533c.044.385.067.78.067 1.184 0 5.394-3.621 9.23-8.6 9.23C6.48 21.414 2 16.934 2 11.414S6.48 1.414 12 1.414c2.493 0 4.587.901 6.178 2.371l-2.5 2.5C14.612 5.285 13.374 4.8 12 4.8c-3.424 0-6.2 2.776-6.2 6.2s2.776 6.2 6.2 6.2c3.014 0 5.072-1.7 5.671-4.2H12v-2z"/></svg>
          </a>
          <!-- <a href="#" class="social-btn" title="Website">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
          </a> -->
        </div>
      </div>

      <!-- Quick Links -->
      <!-- <div>
        <h4 class="footer-col-title">QUICK LINKS</h4>
        <ul class="footer-links">
          <li><a href="#">Home</a></li>
          <li><a href="#">About Us</a></li>
          <li><a href="#">Menu</a></li>
          <li><a href="#">Gallery</a></li>
          <li><a href="#">Reservation</a></li>
          <li><a href="#">Contact</a></li>
        </ul>
      </div> -->

      <!-- Opening Hours -->
      <div class="footer-brand" style="text-align: left;">
        <h4 class="footer-col-title">OPENING HOURS</h4>

          <div class="hours-row"><span>Monday</span><span>10:30 AM – 3:30 PM | 6:00 PM – 10:30 PM</span></div>

          <div class="hours-row"><span>Tuesday</span><span>10:30 AM – 3:30 PM | 6:30 PM – 10:30 PM</span></div>

          <div class="hours-row"><span>Wednesday</span><span>10:30 AM – 3:30 PM | 6:30 PM – 10:30 PM</span></div>

          <div class="hours-row"><span>Thursday</span><span>Closed</span></div>

          <div class="hours-row"><span>Friday</span><span>10:30 AM – 3:30 PM | 6:30 PM – 10:30 PM</span></div>

          <div class="hours-row"><span>Saturday</span><span>10:30 AM – 3:30 PM | 6:30 PM – 10:30 PM</span></div>

          <div class="hours-row"><span>Sunday</span><span>10:30 AM – 3:30 PM | 6:30 PM – 10:30 PM</span></div>

        <p class="hours-note">Closed every Thursday</p>
      </div>

      <!-- Contact -->
      <div class="footer-brand" style="text-align: left;">
        <h4 class="footer-col-title">CONTACT US</h4>

        <div class="contact-item">
          <span class="contact-icon">📍</span>
          <span class="contact-text">Via Bruno Buozzi, 28R, <br>Genova GE, Italy – 16126</span>
        </div>
        <div class="contact-item">
          <span class="contact-icon">📞</span>
          <span class="contact-text" href="tel:+393883084494">+39 388 308 4494</span>
        </div>
        <div class="contact-item">
          <span class="contact-icon">✉️</span>
          <span class="contact-text">spiceskerala2025@gmail.com</span>
        </div>
        <div class="contact-item">
          <span class="contact-icon">🌐</span>
          <span class="contact-text">https://spiceskeralaristoranteindiano.com</span>
        </div>

        <!-- map placeholder -->
        <div class="map-box">
           <iframe
              width="550"
              height="150"
              style="border:0"
              loading="lazy"
              allowfullscreen
              referrerpolicy="no-referrer-when-downgrade"
              src="https://www.google.com/maps/embed/v1/place?key={{ config('services.google_maps.key') }}&q=Via+Bruno+Buozzi+28R+Genova+GE+Italy+16126">
            </iframe>
        </div>
      </div>

    </div>

    <!-- Copyright -->
    <div class="footer-bottom">
      © 2026 Spices Kerala. All Rights Reserved.
    </div>
  </footer>



</x-guest-layout>
