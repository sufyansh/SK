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
            <li><a href="/"  data-page="home">HOME</a></li>
            <!-- <li><a href="/#about" data-page="about">ABOUT US</a></li> -->
            <li><a href="/menus" class="active" data-page="menu">MENU</a></li>
            <!-- <li><a href="/#gallery" data-page="gallery">GALLERY</a></li> -->
            <li><a href="/reservations/step-one" data-page="reservation">RESERVATION</a></li>
            <!-- <li><a href="/#contact" data-page="contact">CONTACT</a></li> -->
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
              <li><a href="/"  data-page="home">HOME</a></li>
              <!-- <li><a href="/#about" data-page="about">ABOUT US</a></li> -->
              <li><a href="/menus" class="active" data-page="menu">MENU</a></li>
              <!-- <li><a href="/#gallery" data-page="gallery">GALLERY</a></li> -->
              <li><a href="/reservations/step-one" data-page="reservation">RESERVATION</a></li>
              <!-- <li><a href="/#contact" data-page="contact">CONTACT</a></li> -->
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

  
        <section id="sec-menu" class="page-section">

            <h2 class="section-title">
                <span class="orn"></span> OUR MENU <span class="orn"></span>
            </h2>

            {{-- CATEGORY TABS --}}
            <div class="menu-tabs">
                @foreach($categories as $category)
                    <button class="menu-tab {{ $loop->first ? 'active' : '' }}"
                            data-tab="{{ $category->id }}">
                        {{ strtoupper($category->name) }}
                    </button>
                @endforeach
            </div>

            {{-- CATEGORY PANELS --}}
            @foreach($categories as $category)
                <div class="menu-panel {{ $loop->first ? 'active' : '' }}"
                    id="tab-{{ $category->id }}">

                    @forelse($category->menus as $menu)

                        <div class="menu-card">

                            {{-- IMAGE --}}
                            <div class="menu-card-img ">
                                <img src="{{ Storage::url($menu->image) }}"
                                    alt="{{ $menu->name }}"
                                    style="width:40%; height:50%; object-fit:cover; border-radius:10px;">
                            </div>

                            {{-- BODY --}}
                            <div class="menu-card-body">

                                <p class="menu-card-name">
                                    {{ strtoupper($menu->name) }}

                                    @if($menu->is_special == 'yes')
                                        <span style="color:#ff9800; font-size:12px;">★ Special</span>
                                    @endif
                                </p>

                                <p class="menu-card-desc">
                                    {{ $menu->description }}
                                </p>
                            </div>

                            {{-- FOOTER --}}
                            <div class="menu-card-footer">
                                <span class="menu-card-price">
                                    ${{ number_format($menu->price, 2) }}
                                </span>

                                <!-- <button class="add-btn">
                                    ORDER
                                </button> -->
                            </div>

                        </div>

                    @empty
                        <p style="padding:20px;">No items in this category.</p>
                    @endforelse

                </div>
            @endforeach

        </section>
      
</x-guest-layout>
