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
            <li><a href="/" data-page="home">HOME</a></li>
            <!-- <li><a href="/#about" data-page="about">ABOUT US</a></li> -->
            <li><a href="/menus" data-page="menu">MENU</a></li>
            <!-- <li><a href="/#gallery" data-page="gallery">GALLERY</a></li> -->
            <li><a href="/reservations/step-one" class="active" data-page="reservation">RESERVATION</a></li>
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
        <!-- <div class="menu-overlay" id="menuOverlay"></div> -->

        <!-- Mobile drawer -->
        <div class="mobile-menu" id="mobileMenu" role="dialog" aria-label="Navigation menu">
          <div class="mobile-menu-header">
            <span class="mobile-menu-brand">SPICES KERALA</span>
            <button class="mobile-close" id="mobileClose" aria-label="Close menu">✕</button>
          </div>
        <ul class="mobile-nav-links" id="mobileNavLinks">
            <li><a href="/"  data-page="home">HOME</a></li>
            <!-- <li><a href="/#about" data-page="about">ABOUT US</a></li> -->
            <li><a href="/menus" data-page="menu">MENU</a></li>
            <!-- <li><a href="/#gallery" data-page="gallery">GALLERY</a></li> -->
            <li><a href="/reservations/step-one" class="active" data-page="reservation">RESERVATION</a></li>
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

  

        <section id="sec-reservation" class="page-section">
            <h2 class="section-title"><span class="orn"></span> RESERVATION <span class="orn"></span></h2>

            <div class="form-container">
                <h3 class="form-heading">Book Your Table</h3>
                <p class="form-sub">Reserve your experience at Spices Kerala</p>
                <div class="form-divider"></div>

                <!-- Step indicator -->
                <div class="step-indicator">
                <div class="step active" id="step-ind-1"><div class="step-num">1</div><div class="step-label">DETAILS</div></div>
                <div class="step-line"></div>
                <div class="step" id="step-ind-2"><div class="step-num">2</div><div class="step-label">DATE & TIME</div></div>
                <div class="step-line"></div>
                <div class="step" id="step-ind-3"><div class="step-num">3</div><div class="step-label">CONFIRM</div></div>
                </div>

                <!-- Step 1 -->
                <div class="form-step active" id="res-step1">
                  <div class="form-grid">
                      <div class="form-group">
                      <label class="form-label">FIRST NAME *</label>
                      <input type="text" class="form-input" id="res-fname" placeholder="John"/>
                      </div>
                      <div class="form-group">
                      <label class="form-label">LAST NAME </label>
                      <input type="text" class="form-input" id="res-lname" placeholder="Doe"/>
                      </div>
                      <div class="form-group">
                      <label class="form-label">EMAIL *</label>
                      <input type="email" class="form-input" id="res-email" placeholder="john@example.com"/>
                      </div>
                      <div class="form-group">
                      <label class="form-label">PHONE *</label>
                      <input type="tel" class="form-input" id="res-phone" placeholder="+1 555 000 0000"/>
                      </div>
                      <div class="form-group">
                      <label class="form-label">NUMBER OF GUESTS *</label>
                      <select class="form-select" id="res-guests">
                          <option value="1">1 Guest</option>
                          <option value="2" selected>2 Guests</option>
                          <option value="3">3 Guests</option>
                          <option value="4">4 Guests</option>
                          <option value="5">5 Guests</option>
                          <option value="6">6+ Guests</option>
                      </select>
                      </div>
                      <div class="form-group">
                      <label class="form-label">RESERVATION DATE *</label>
                      <input
                            type="datetime-local"
                            class="form-input"
                            id="res-date"
                            min="{{ $min_date->format('Y-m-d\TH:i') }}"
                            max="{{ $max_date->format('Y-m-d\TH:i') }}"
                            value="{{ $reservation ? \Carbon\Carbon::parse($reservation->res_date)->format('Y-m-d\TH:i') : '' }}"
                        >
                      </div>
                       <div class="form-group full">
                      <label class="form-label">SPECIAL REQUESTS</label>
                      <textarea id="description" class="form-textarea" placeholder="Any special requests or notes for us…"></textarea>
                      </div>             
                  </div>
                  <button class="form-next" onclick="resNext(1)">NEXT STEP →</button>
                  </div>

                <!-- Step 2 -->
                <div class="form-step" id="res-step2">
                  <div class="form-grid">
                      <!-- <div class="form-group">
                      <label class="form-label">DATE *</label>
                      <input type="date" class="form-input" id="res-date"/>
                      </div>
                      <div class="form-group">
                      <label class="form-label">PREFERRED TIME *</label>
                      <select class="form-select" id="res-time">
                          <option>11:30 AM</option>
                          <option>12:00 PM</option>
                          <option>12:30 PM</option>
                          <option>1:00 PM</option>
                          <option>7:00 PM</option>
                          <option>7:30 PM</option>
                          <option>8:00 PM</option>
                          <option>8:30 PM</option>
                          <option>9:00 PM</option>
                      </select>
                      </div> -->
                      <div class="form-group">
                          
                                            
                                        
                      <label class="form-label">SEATING PREFERENCE</label>
                      <select class="form-select" id="table-select">
                    </select>
                      </div>
                      <!-- <div class="form-group">
                      <label class="form-label">DIETARY REQUIREMENTS</label>
                      <select class="form-select">
                          <option>None</option>
                          <option>Vegetarian</option>
                          <option>Vegan</option>
                          <option>Gluten-Free</option>
                          <option>Nut Allergy</option>
                      </select> -->
                      </div>
                     
                  </div>
                   
                    <div id="step2-buttons" style="display:none;">
                        <button class="form-back" onclick="resBack(2)">← BACK</button>
                        <button class="form-next" onclick="resNext(2)">REVIEW →</button>
                    </div>
                  </div>

                <!-- Step 3 -->
                <div class="form-step" id="res-step3">
                  <div style="background:rgba(200,146,42,.08); border:1px solid rgba(176,120,48,.3); border-radius:5px; padding:20px; margin-bottom:20px;">
                      <h4 style="font-family:'Cinzel',serif; font-size:.72rem; letter-spacing:.12em; color:var(--brown-text); margin-bottom:14px; border-bottom:1px solid rgba(176,120,48,.25); padding-bottom:8px;">RESERVATION SUMMARY</h4>
                      <div id="res-summary" style="font-size:.9rem; color:#5a3a1a; line-height:2;"></div>
                  </div>
                  <div class="form-group full" style="margin-bottom:0;">
                      <label class="form-label">CONFIRM YOUR DETAILS ARE CORRECT</label>
                      <label style="display:flex;align-items:center;gap:10px;font-size:.9rem;color:#5a3a1a;margin-top:8px;cursor:pointer;">
                      <input type="checkbox" id="res-confirm" style="width:16px;height:16px;accent-color:var(--gold);"/>
                      I agree to the reservation policy and cancellation terms.
                      </label>
                  </div>
                  <div id="step3-buttons" style="display:none;">
                    <button class="form-back" onclick="resBack(3)">← BACK</button>
                    <button class="form-submit" onclick="resSubmit()">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                        CONFIRM RESERVATION
                    </button>
                  </div>
                  </div>

                <!-- Success -->
                <div class="success-box" id="res-success">
                <div class="success-icon">🎉</div>
                <h3>Reservation Confirmed!</h3>
                <p>Thank you! We look forward to welcoming you to Spices Kerala.<br>A confirmation email has been sent to your inbox.</p>
                <button class="form-submit" style="margin:20px auto 0; display:inline-flex;" onclick="resReset()">MAKE ANOTHER RESERVATION</button>
                </div>
            </div>
        </section>

      
</x-guest-layout>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    toastr.options = {
      closeButton: true,
      progressBar: true,
      positionClass: "toast-top-right"
  };
     /* ── RESERVATION MULTI-STEP ── */
    let currentStep = 1;
    // function resNext(from) {
    //     if (from === 1) {
    //       const date = document.getElementById('res-date').value;
          
    //         const fname = document.getElementById('res-fname').value.trim();
    //         // const email = document.getElementById('res-email').value.trim();
    //         const phone = document.getElementById('res-phone').value.trim();
              
    //         if (!fname || !phone) { alert('Please fill in your name and phone number.'); return; }
    //         if (!date) { alert('Please select a date.'); return; }
    //     }
    //     if (from === 2) {
    //         // const date = document.getElementById('res-date').value;
    //         // if (!date) { alert('Please select a date.'); return; }
    //         // build summary
    //         const summary = document.getElementById('res-summary');
    //         summary.innerHTML = `
    //           <strong>Name:</strong> ${document.getElementById('res-fname').value} ${document.getElementById('res-lname').value}<br>
    //           <strong>Email:</strong> ${document.getElementById('res-email').value}<br>
    //           <strong>Phone:</strong> ${document.getElementById('res-phone').value}<br>
    //           <strong>Guests:</strong> ${document.getElementById('res-guests').value}<br>
    //           <strong>Date:</strong> ${new Date(date).toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}<br>
    //           <strong>Time:</strong> ${document.getElementById('res-time').value}
    //         `;
    //     }
    //     currentStep = from + 1;
    //     updateResSteps();
    // }
    function buildSummary()
    {
           let selectedTable = $('#table-select option:selected').text();
          let date = $('#res-date').val();

          let formattedDate = date
              ? new Date(date).toLocaleDateString('en-US', {
                  weekday: 'long',
                  year: 'numeric',
                  month: 'long',
                  day: 'numeric'
              })
              : '';

           $('#res-summary').html(`
            <div class="summary-row"><b>Name:</b> ${$('#res-fname').val()} ${$('#res-lname').val()}</div>
            <div class="summary-row"><b>Email:</b> ${$('#res-email').val()}</div>
            <div class="summary-row"><b>Phone:</b> ${$('#res-phone').val()}</div>
            <div class="summary-row"><b>Guests:</b> ${$('#res-guests').val()}</div>
            <div class="summary-row"><b>Date:</b> ${formattedDate}</div>
            <div class="summary-row"><b>Table:</b> ${selectedTable}</div>
            <div class="summary-row"><b>Special Request:</b> ${$('#description').val()  }</div>

        `);

      }
    function resNext(from)
    {
        if(from === 1){

            $.ajax({
                url: "{{ route('reservations.store.step.one') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    first_name: $('#res-fname').val(),
                    last_name: $('#res-lname').val(),
                    email: $('#res-email').val(),
                    tel_number: $('#res-phone').val(),
                    guest_number: $('#res-guests').val(),
                    description: $('#description').val(),
                    res_date: $('#res-date').val()
                },

                beforeSend:function(){

                    $('.form-next').prop('disabled', true)
                        .text('Checking Availability...');
                },

                success:function(response){

                    $('#table-select').html('');

                    if(response.tables.length === 0){

                        Swal.fire({
                            icon:'warning',
                            title:'No Tables Available',
                            text:'Please choose another date or time'
                        });

                        return;
                    }

                    $.each(response.tables,function(index,table){

                        $('#table-select').append(`
                            <option value="${table.id}">
                                ${table.name} (${table.guest_number} Guests)
                            </option>
                        `);

                    });

                    currentStep = 2;
                    updateResSteps();

                    toastr.success('Tables loaded successfully');
                },

                error:function(xhr){

                    let errors = xhr.responseJSON.errors;

                    let message = '';

                    $.each(errors,function(key,val){
                        message += val[0] + '<br>';
                    });

                    toastr.error(message);
                },

                complete:function(){
                    $('.form-next')
                        .prop('disabled', false)
                        .text('NEXT STEP →');
                }
            });

            return;
        }

        if(from === 2){
                  buildSummary();
                  currentStep = 3;
                  updateResSteps();
                  }
                 
      
    }
    function resBack(from) {
        currentStep = from - 1;
        updateResSteps();
    }
    function updateResSteps() {
        for (let i = 1; i <= 3; i++) {
            document.getElementById('res-step' + i).classList.toggle('active', i === currentStep);
            const ind = document.getElementById('step-ind-' + i);
            ind.classList.toggle('active', i === currentStep);
            ind.classList.toggle('done', i < currentStep);
        }
          // BUTTON VISIBILITY CONTROL

          $('#btn-step1-next').hide();
          $('#step2-buttons').hide();
          $('#step3-buttons').hide();

          if (currentStep === 1) {
              $('#btn-step1-next').show();
          }

          if (currentStep === 2) {
              $('#step2-buttons').show();
          }

          if (currentStep === 3) {
              $('#step3-buttons').show();
          }
    }
    // function resSubmit() {
    //     if (!document.getElementById('res-confirm').checked) { alert('Please confirm the reservation policy.'); return; }
    //     for (let i = 1; i <= 3; i++) document.getElementById('res-step' + i).classList.remove('active');
    //     document.querySelector('.step-indicator').style.display = 'none';
    //     document.getElementById('res-success').style.display = 'block';
    // }
    function resSubmit()
    {
        if(!$('#res-confirm').is(':checked')){

            toastr.warning('Please confirm reservation policy');

            return;
        }

        $.ajax({

            url:"{{ route('reservations.store.step.two') }}",

            type:"POST",

            data:{
                _token:"{{ csrf_token() }}",
                table_id:$('#table-select').val()
            },

            beforeSend:function(){

                $('.form-submit')
                    .prop('disabled',true)
                    .text('Saving...');
            },

            success:function(response){

                toastr.success('Reservation confirmed');

                for(let i=1;i<=3;i++){
                    $('#res-step'+i).removeClass('active');
                }

                $('.step-indicator').hide();

                $('#res-success').show();
            },

            error:function(){

                toastr.error('Reservation failed');
            },

            complete:function(){

                $('.form-submit')
                    .prop('disabled',false)
                    .text('CONFIRM RESERVATION');
            }
        });
    }
    function resReset() {
        currentStep = 1;
        document.querySelector('.step-indicator').style.display = 'flex';
        document.getElementById('res-success').style.display = 'none';
        document.getElementById('res-confirm').checked = false;
        updateResSteps();
    }
    </script>