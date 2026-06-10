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
 <!-- <section class="home" id="home">
        <div class="home-text">
			
            <span>Welcome to our</span>
            <h1>Taste the Soul of<br>Kerala!</h1>
			<br>
			<span >Authentic South Indian Cuisine.</span>
			<div class="title-line">
				<img src="{{ asset('zendo_assets/images/line.png') }}" alt="decorative line">
			</div>
            <p>Experience the rich heritage of Kerala through traditional recipes,
			 <br>aromatic spices and warm hospitality</p>
            <a href="/menus" class="btn">Our Menu</a>
			<a href="/reservations/step-one" class="btn ">
							Book a Table
						</a>
        </div>
        <div class="home-img">
            <img src="{{ asset('zendo_assets/images/logo.png') }}"  alt="food image">
        </div>
    </section> -->

	
	<!-- -->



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
							<img src="{{ Storage::url($menu->image) }}"  alt="Kerala Fish Curry" class="dish-photo" style="object-fit: cover; width: 100%; height: 100%;"/>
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
		<section class="about-section">

			<!-- Left: Kerala scenic image -->
			<div class="about-image">
			<!-- Kerala backwater + spice landscape illustration -->
			<svg viewBox="0 0 400 320" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
				<!-- sky -->
				<defs>
				<linearGradient id="sky" x1="0" y1="0" x2="0" y2="1">
					<stop offset="0%" stop-color="#1a3a55"/>
					<stop offset="100%" stop-color="#3a6a40"/>
				</linearGradient>
				<linearGradient id="water" x1="0" y1="0" x2="0" y2="1">
					<stop offset="0%" stop-color="#2a4a60"/>
					<stop offset="100%" stop-color="#1a3040"/>
				</linearGradient>
				<linearGradient id="spice1" x1="0" y1="0" x2="0" y2="1">
					<stop offset="0%" stop-color="#c04010"/>
					<stop offset="100%" stop-color="#802808"/>
				</linearGradient>
				</defs>

				<!-- background sky/land -->
				<rect width="400" height="320" fill="url(#sky)"/>

				<!-- distant treeline -->
				<ellipse cx="60"  cy="120" rx="45" ry="60" fill="#1a5025" opacity=".9"/>
				<ellipse cx="130" cy="100" rx="40" ry="70" fill="#1e5a28" opacity=".95"/>
				<ellipse cx="200" cy="110" rx="50" ry="65" fill="#1a4820" opacity=".85"/>
				<ellipse cx="280" cy="95"  rx="45" ry="72" fill="#1e5228" opacity=".9"/>
				<ellipse cx="360" cy="112" rx="42" ry="62" fill="#1a4a22" opacity=".85"/>

				<!-- palm trunks -->
				<line x1="130" y1="100" x2="128" y2="175" stroke="#5a3010" stroke-width="3"/>
				<line x1="280" y1="92"  x2="278" y2="175" stroke="#5a3010" stroke-width="3"/>
				<!-- palm fronds -->
				<ellipse cx="130" cy="100" rx="28" ry="12" fill="#2a7030" transform="rotate(-20 130 100)"/>
				<ellipse cx="130" cy="100" rx="28" ry="12" fill="#2a7030" transform="rotate(20 130 100)"/>
				<ellipse cx="280" cy="92"  rx="28" ry="12" fill="#2a7030" transform="rotate(-25 280 92)"/>
				<ellipse cx="280" cy="92"  rx="28" ry="12" fill="#2a7030" transform="rotate(15 280 92)"/>

				<!-- water -->
				<rect x="0" y="175" width="400" height="145" fill="url(#water)"/>
				<!-- water shimmer lines -->
				<line x1="20"  y1="190" x2="80"  y2="190" stroke="#4a7a90" stroke-width="1" opacity=".5"/>
				<line x1="120" y1="200" x2="200" y2="200" stroke="#4a7a90" stroke-width="1" opacity=".4"/>
				<line x1="250" y1="185" x2="330" y2="185" stroke="#4a7a90" stroke-width="1" opacity=".5"/>
				<line x1="50"  y1="215" x2="150" y2="215" stroke="#4a7a90" stroke-width="1" opacity=".3"/>

				<!-- houseboat -->
				<rect x="80" y="190" width="240" height="55" rx="4" fill="#6a3810"/>
				<rect x="95" y="165" width="210" height="30" rx="3" fill="#8a5020"/>
				<!-- roof arch -->
				<ellipse cx="200" cy="165" rx="110" ry="22" fill="#7a4518"/>
				<!-- boat windows -->
				<rect x="110" y="172" width="22" height="14" rx="2" fill="#c8b080" opacity=".7"/>
				<rect x="145" y="172" width="22" height="14" rx="2" fill="#c8b080" opacity=".7"/>
				<rect x="233" y="172" width="22" height="14" rx="2" fill="#c8b080" opacity=".7"/>
				<rect x="268" y="172" width="22" height="14" rx="2" fill="#c8b080" opacity=".7"/>
				<!-- boat reflection -->
				<rect x="80" y="245" width="240" height="20" rx="4" fill="#2a4a60" opacity=".5"/>

				<!-- spice overlay — bowls on left -->
				<circle cx="50"  cy="260" r="38" fill="#c04010" opacity=".75"/>
				<circle cx="30"  cy="240" r="28" fill="#d08020" opacity=".70"/>
				<circle cx="75"  cy="280" r="25" fill="#206020" opacity=".60"/>
				<!-- spice mounds -->
				<ellipse cx="50"  cy="252" rx="32" ry="10" fill="#e06820" opacity=".85"/>
				<ellipse cx="30"  cy="234" rx="22" ry="7"  fill="#e0a030" opacity=".80"/>
				<ellipse cx="75"  cy="272" rx="20" ry="7"  fill="#308030" opacity=".75"/>

				<!-- star anise and pods scattered -->
				<circle cx="10" cy="200" r="6" fill="#805018" opacity=".6"/>
				<circle cx="385" cy="220" r="5" fill="#608030" opacity=".55"/>
				<circle cx="370" cy="270" r="8" fill="#903010" opacity=".5"/>

				<!-- vignette overlay -->
				<rect width="400" height="320" fill="url(#vig)" opacity=".25"/>
				<defs>
				<radialGradient id="vig" cx="50%" cy="50%" r="70%">
					<stop offset="0%" stop-color="transparent"/>
					<stop offset="100%" stop-color="#0a0500"/>
				</radialGradient>
				</defs>
			</svg>
			</div>

			<!-- Middle: About text -->
			<div class="about-text">
			<h3 class="about-heading">ABOUT SPICES KERALA</h3>
			<div class="about-divider"></div>
			<p class="about-para">
				At Spices Kerala, we bring centuries-old recipes from the beautiful land of Kerala to your table. Our chefs use authentic spices, fresh ingredients and traditional cooking methods to create dishes that are rich in flavor and tradition.
			</p>
			<a href="/about" class="read-more-btn">READ MORE</a>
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
        <div class="spice-icon">🫙</div>
        <div class="spice-info">
          <p class="spice-name">BLACK PEPPER</p>
          <p class="spice-desc">Known as the King of Spices. Adds bold flavor and aroma.</p>
        </div>
      </div>

      <div class="spice-item">
        <div class="spice-icon">🌿</div>
        <div class="spice-info">
          <p class="spice-name">CARDAMOM</p>
          <p class="spice-desc">The Queen of Spices. Sweet, strong and aromatic.</p>
        </div>
      </div>

      <div class="spice-item">
        <div class="spice-icon">🪵</div>
        <div class="spice-info">
          <p class="spice-name">CINNAMON</p>
          <p class="spice-desc">Warm and sweet. Perfect for rich flavors.</p>
        </div>
      </div>

      <div class="spice-item">
        <div class="spice-icon">🌸</div>
        <div class="spice-info">
          <p class="spice-name">CLOVES</p>
          <p class="spice-desc">Small in size but rich in taste.</p>
        </div>
      </div>

      <div class="spice-item">
        <div class="spice-icon">🟡</div>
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
  <section class="gallery-section">
    <h2 class="section-title">
      <span class="orn"></span>
      GALLERY
      <span class="orn"></span>
    </h2>

    <div class="gallery-grid">
      <div class="gallery-item">
        <div class="gal-placeholder gp1">🍽️</div>
      </div>
      <div class="gallery-item">
        <div class="gal-placeholder gp2">🫓</div>
      </div>
      <div class="gallery-item">
        <div class="gal-placeholder gp3">🍛</div>
      </div>
      <div class="gallery-item">
        <div class="gal-placeholder gp4">🕯️</div>
      </div>
      <div class="gallery-item">
        <div class="gal-placeholder gp5">🌿</div>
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
    <div class="footer-grid">

      <!-- Brand -->
      <div class="footer-brand">
        <div class="brand-logo">
          <div class="brand-logo-icon">🌶️</div>
          <div>
            <div class="brand-name">SPICES KERALA</div>
            <div class="brand-tagline">— RISTORANTE INDIANO —</div>
          </div>
        </div>
        <div class="brand-divider"></div>
        <p class="brand-desc">Authentic South Indian Restaurant<br>Bringing the flavors of Kerala<br>to your table.</p>
        <div class="social-row">
          <a href="#" class="social-btn" title="Facebook">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
          </a>
          <a href="#" class="social-btn" title="Instagram">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
          </a>
          <a href="#" class="social-btn" title="Google">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><path d="M12 11h8.533c.044.385.067.78.067 1.184 0 5.394-3.621 9.23-8.6 9.23C6.48 21.414 2 16.934 2 11.414S6.48 1.414 12 1.414c2.493 0 4.587.901 6.178 2.371l-2.5 2.5C14.612 5.285 13.374 4.8 12 4.8c-3.424 0-6.2 2.776-6.2 6.2s2.776 6.2 6.2 6.2c3.014 0 5.072-1.7 5.671-4.2H12v-2z"/></svg>
          </a>
          <a href="#" class="social-btn" title="Website">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
          </a>
        </div>
      </div>

      <!-- Quick Links -->
      <div>
        <h4 class="footer-col-title">QUICK LINKS</h4>
        <ul class="footer-links">
          <li><a href="#">Home</a></li>
          <li><a href="#">About Us</a></li>
          <li><a href="#">Menu</a></li>
          <li><a href="#">Gallery</a></li>
          <li><a href="#">Reservation</a></li>
          <li><a href="#">Contact</a></li>
        </ul>
      </div>

      <!-- Opening Hours -->
      <div>
        <h4 class="footer-col-title">OPENING HOURS</h4>
        <div class="hours-row"><span>Mon – Thu</span><span>11:30 AM – 10:30 PM</span></div>
        <div class="hours-row"><span>Fri – Sat</span><span>11:30 AM – 11:00 PM</span></div>
        <div class="hours-row"><span>Sunday</span><span>11:30 AM – 10:00 PM</span></div>
        <p class="hours-note">We are open all days</p>
      </div>

      <!-- Contact -->
      <div>
        <h4 class="footer-col-title">CONTACT US</h4>

        <div class="contact-item">
          <span class="contact-icon">📍</span>
          <span>123 Spice Street, Flavor City,<br>California, USA – 90001</span>
        </div>
        <div class="contact-item">
          <span class="contact-icon">📞</span>
          <span>+1 (555) 123-4567</span>
        </div>
        <div class="contact-item">
          <span class="contact-icon">✉️</span>
          <span>info@spiceskerala.com</span>
        </div>
        <div class="contact-item">
          <span class="contact-icon">🌐</span>
          <span>www.spiceskerala.com</span>
        </div>

        <!-- map placeholder -->
        <div class="map-box">
          <svg viewBox="0 0 280 90" xmlns="http://www.w3.org/2000/svg">
            <!-- grid lines -->
            <rect width="280" height="90" fill="#e8e2d4"/>
            <!-- roads -->
            <line x1="0"   y1="30" x2="280" y2="30" stroke="#fff" stroke-width="6"/>
            <line x1="0"   y1="60" x2="280" y2="60" stroke="#fff" stroke-width="4"/>
            <line x1="70"  y1="0"  x2="70"  y2="90" stroke="#fff" stroke-width="5"/>
            <line x1="160" y1="0"  x2="160" y2="90" stroke="#fff" stroke-width="4"/>
            <line x1="220" y1="0"  x2="220" y2="90" stroke="#fff" stroke-width="3"/>
            <!-- blocks -->
            <rect x="0"   y="0"  width="65"  height="25" fill="#d4c9b0" rx="1"/>
            <rect x="75"  y="0"  width="80"  height="25" fill="#d4c9b0" rx="1"/>
            <rect x="165" y="0"  width="50"  height="25" fill="#d4c9b0" rx="1"/>
            <rect x="0"   y="35" width="65"  height="20" fill="#d4c9b0" rx="1"/>
            <rect x="75"  y="35" width="80"  height="20" fill="#d4c9b0" rx="1"/>
            <rect x="165" y="35" width="50"  height="20" fill="#d4c9b0" rx="1"/>
            <rect x="0"   y="65" width="65"  height="25" fill="#d4c9b0" rx="1"/>
            <rect x="75"  y="65" width="80"  height="25" fill="#d4c9b0" rx="1"/>
            <rect x="165" y="65" width="50"  height="25" fill="#d4c9b0" rx="1"/>
            <!-- pin -->
            <circle cx="160" cy="30" r="10" fill="#c8922a" opacity=".9"/>
            <circle cx="160" cy="30" r="5"  fill="#fff"/>
            <line x1="160" y1="40" x2="160" y2="48" stroke="#c8922a" stroke-width="2.5" stroke-linecap="round"/>
          </svg>
        </div>
      </div>

    </div>

    <!-- Copyright -->
    <div class="footer-bottom">
      © 2026 Spices Kerala. All Rights Reserved.
    </div>
  </footer>



</x-guest-layout>
