<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Casa Rafael Business Inn &amp; Events Place</title>
<link rel="icon" type="image/jpeg" href="{{ asset('img/Casa.jpg') }}">
<link rel="shortcut icon" type="image/jpeg" href="{{ asset('img/Casa.jpg') }}">
<meta name="description" content="Book your stay at Casa Rafael Business Inn and Events Place in General Santos City.">
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="{{ asset('css/book-room.css') }}">
</head>
<body>

<!-- TOP BAR -->
<div class="topbar">
  <i class="fas fa-tag"></i>&nbsp; Best rates guaranteed when you book directly &nbsp;|&nbsp;
  <a href="{{ route('guest.login') }}">Sign in</a> to manage your bookings
</div>

<!-- NAVBAR -->
<nav class="navbar" id="home">
  <div class="nav-inner">
    <a href="{{ route('public.booking.form') }}" class="nav-logo">
      <img src="{{ asset('img/Casa.jpg') }}" alt="Casa Rafael" class="nav-logo-img">
    </a>
    <div class="nav-tabs">
      <a href="#home"         class="nav-tab active"><i class="fas fa-home"></i> Home</a>
      <a href="#rooms"        class="nav-tab"><i class="fas fa-bed"></i> Rooms</a>
      <a href="#dine"         class="nav-tab"><i class="fas fa-utensils"></i> Café Aida</a>
      <a href="#location"     class="nav-tab"><i class="fas fa-map-marker-alt"></i> Location</a>
      <a href="#contact"      class="nav-tab"><i class="fas fa-headset"></i> Contact</a>
    </div>
    <div class="nav-right">
      <a href="{{ route('guest.login') }}" class="btn-signin">Sign In</a>
      <a href="#booking-widget" class="btn-booknow"><i class="fas fa-calendar-check"></i> Book Now</a>
    </div>
    <div class="hamburger" id="hamburger" onclick="toggleMenu()"><span></span><span></span><span></span></div>
  </div>
</nav>
<div class="mobile-nav" id="mobileNav">
  <a href="#home"     onclick="toggleMenu()"><i class="fas fa-home"></i> Home</a>
  <a href="#rooms"    onclick="toggleMenu()"><i class="fas fa-bed"></i> Rooms</a>
  <a href="#dine"     onclick="toggleMenu()"><i class="fas fa-utensils"></i> Café Aida</a>
  <a href="#location" onclick="toggleMenu()"><i class="fas fa-map-marker-alt"></i> Location</a>
  <a href="#contact"  onclick="toggleMenu()"><i class="fas fa-headset"></i> Contact</a>
  <div class="mn-div"></div>
  <a href="{{ route('guest.login') }}" class="btn-booknow" onclick="toggleMenu()"><i class="fas fa-user"></i> Sign In / My Account</a>
</div>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <div class="hero-eyebrow"><i class="fas fa-star"></i>&nbsp; Trusted by thousands of guests</div>
    <h1>Your Perfect Stay at<br><span>Casa Rafael</span></h1>
    <p class="hero-sub">Casa Rafael Business Inn is the answer for business and leisure traveler's need for affordable, comfortable yet adequately-equipped hotel accommodations.</p>
    <div class="hero-pills">
      <span class="hero-pill"><i class="fas fa-bed"></i> 20+ Rooms</span>
      <span class="hero-pill"><i class="fas fa-concierge-bell"></i> 24/7 Service</span>
      <span class="hero-pill"><i class="fas fa-parking"></i> Free Parking</span>
      <span class="hero-pill"><i class="fas fa-wifi"></i> Free WiFi</span>
    </div>
  </div>
</section>

<!-- BOOKING WIDGET -->
<div class="widget-wrap" id="booking-widget" data-avail-url="{{ route('public.booking.check-availability') }}">
  <div class="widget">

    <!-- Tab bar -->
    <div class="widget-tabs">
      <button class="widget-tab active" onclick="switchWidgetTab(this,'room')"><i class="fas fa-bed"></i><span> Book a Room</span></button>
      <button class="widget-tab" onclick="switchWidgetTab(this,'event')"><i class="fas fa-glass-cheers"></i><span> Book an Event</span></button>
    </div>

    <!-- ROOM TAB -->
    <div id="tabRoom">
      <div class="steps">
        <div class="step-item">
          <div class="step-num active" id="snum1">1</div>
          <div class="step-label active" id="slbl1">Select Dates</div>
        </div>
        <div class="step-line" id="sline1"></div>
        <div class="step-item">
          <div class="step-num pending" id="snum2">2</div>
          <div class="step-label pending" id="slbl2">Available Rooms</div>
        </div>
        <div class="step-line" id="sline2"></div>
        <div class="step-item">
          <div class="step-num pending" id="snum3">3</div>
          <div class="step-label pending" id="slbl3">Your Details</div>
        </div>
      </div>

      <!-- Step 1 -->
      <div class="step-panel active" id="step1">
        @if(session('success'))
          <div class="alert alert-success"><i class="fas fa-check-circle" style="flex-shrink:0;margin-top:1px;"></i><div>{{ session('success') }}</div></div>
        @endif
        @if($errors->any())
          <div class="alert alert-danger"><i class="fas fa-exclamation-circle" style="flex-shrink:0;margin-top:1px;"></i><div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div></div>
        @endif
        <div class="frow">
          <div class="fgroup">
            <label class="flabel"><i class="fas fa-calendar-alt"></i> <span id="ciLabel">Check-in Date</span></label>
            <input type="text" id="s1_ci" class="finput" placeholder="Select check-in" readonly>
          </div>
          <div class="fgroup" id="coGroup">
            <label class="flabel"><i class="fas fa-calendar-check"></i> Check-out Date</label>
            <input type="text" id="s1_co" class="finput" placeholder="Select check-out" readonly>
          </div>
          <div class="fgroup">
            <label class="flabel"><i class="fas fa-filter"></i> Room Type <span style="font-weight:400;color:#ccc;font-size:9px;">(optional)</span></label>
            <select id="s1_type" class="finput" onchange="onTypeChange()">
              <option value="">All room types</option>
              @foreach($roomTypes as $type)
                @if(stripos($type, 'function') === false)
                <option value="{{ $type }}">{{ ucfirst(str_replace('_',' ',$type)) }}</option>
                @endif
              @endforeach
            </select>
          </div>
          <div class="fgroup">
            <button class="btn-check" id="btnCheck" onclick="doCheck()" disabled>
              <i class="fas fa-search"></i> Check Availability
            </button>
          </div>
        </div>
        <p class="step-hint"><i class="fas fa-info-circle"></i> Check-in: 2:00 PM &nbsp;&middot;&nbsp; Check-out: 12:00 PM &nbsp;&middot;&nbsp; Same-day turnover allowed</p>
      </div>

      <!-- Step 2 -->
      <div class="step-panel" id="step2">
        <div class="avail-header">
          <div>
            <h3 id="availTitle">Available Rooms</h3>
            <div class="avail-sub" id="availSub"></div>
          </div>
          <button class="btn-back" onclick="goStep(1)"><i class="fas fa-arrow-left"></i> Change Dates</button>
        </div>
        <div class="nights-bar" id="nightsBar"></div>
        <div id="availResults"></div>
      </div>

      <!-- Step 3 -->
      <div class="step-panel" id="step3">
        <div class="step3-header">
          <div class="room-summary" id="roomSummary">
            <div class="rs-icon"><i class="fas fa-bed"></i></div>
            <div class="rs-info"><h4 id="srName">Room</h4><p id="srDates"></p></div>
            <div class="rs-price"><strong id="srTotal">&#8369;0</strong><small id="srNights"></small></div>
          </div>
          <button class="btn-back" onclick="goStep(2)"><i class="fas fa-arrow-left"></i> Back</button>
        </div>
        <div class="cost-box" id="costBox"></div>

        {{-- Add-on Services --}}
        @if($services->isNotEmpty() || $amenities->isNotEmpty())
        <div id="servicesSection" style="margin-bottom:14px;">

          {{-- Amenity Extras --}}
          @if($amenities->isNotEmpty())
          <div style="margin-bottom:12px;">
            <div style="font-size:10px;font-weight:700;color:#aaa;text-transform:uppercase;letter-spacing:.7px;margin-bottom:8px;">
              <i class="fas fa-bed" style="color:#2d7a4f;"></i> Room Extras <span style="font-weight:400;color:#bbb;">(optional)</span>
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:6px;">
              @foreach($amenities as $amenity)
              @if($amenity->price > 0)
              <button type="button"
                class="svc-chip"
                data-id="{{ $amenity->id }}"
                data-name="{{ $amenity->name }}"
                data-price="{{ $amenity->price }}"
                data-unit="{{ $amenity->unit ?? 'per night' }}"
                data-type="amenity"
                onclick="toggleAddon(this)">
                <i class="fas fa-plus svc-chip-icon"></i>
                @if($amenity->icon)<i class="fas {{ $amenity->icon }}" style="font-size:10px;"></i>@endif
                {{ $amenity->name }}
                <span class="svc-chip-price">&#8369;{{ number_format($amenity->price, 2) }}/{{ $amenity->unit ?? 'per night' }}</span>
              </button>
              @endif
              @endforeach
            </div>
          </div>
          @endif

          {{-- Orderable Services --}}
          @if($services->isNotEmpty())
          <div>
            <div style="font-size:10px;font-weight:700;color:#aaa;text-transform:uppercase;letter-spacing:.7px;margin-bottom:8px;">
              <i class="fas fa-concierge-bell" style="color:#2d7a4f;"></i> Add-on Services <span style="font-weight:400;color:#bbb;">(optional)</span>
            </div>
            @foreach($services as $categoryKey => $categoryServices)
            <div style="margin-bottom:10px;">
              <div style="font-size:10px;font-weight:600;color:#888;margin-bottom:6px;">{{ \App\Models\Catalog::getServiceCategories()[$categoryKey] ?? ucfirst(str_replace('_',' ',$categoryKey)) }}</div>
              <div style="display:flex;flex-wrap:wrap;gap:6px;">
                @foreach($categoryServices as $svc)
                <button type="button"
                  class="svc-chip"
                  data-id="{{ $svc->id }}"
                  data-name="{{ $svc->name }}"
                  data-price="{{ $svc->price }}"
                  data-unit="{{ $svc->unit }}"
                  data-type="service"
                  onclick="toggleAddon(this)">
                  <i class="fas fa-plus svc-chip-icon"></i>
                  {{ $svc->name }}
                  <span class="svc-chip-price">&#8369;{{ number_format($svc->price, 2) }}/{{ $svc->unit }}</span>
                </button>
                @endforeach
              </div>
            </div>
            @endforeach
          </div>
          @endif

        </div>
        @endif
        <form method="POST" action="{{ route('public.booking.store') }}" id="bookingForm">
          @csrf
          <input type="hidden" name="room_type" id="f_room_type">
          <input type="hidden" name="check_in" id="f_ci">
          <input type="hidden" name="check_out" id="f_co">
          <div id="f_services_wrap"></div>
          <div id="f_amenities_wrap"></div>
          <div class="form-grid">
            <div class="fgroup">
              <label class="flabel"><i class="fas fa-user"></i> First Name</label>
              <input type="text" name="first_name" class="finput" placeholder="First name" value="{{ old('first_name') }}" required>
            </div>
            <div class="fgroup">
              <label class="flabel"><i class="fas fa-user"></i> Last Name</label>
              <input type="text" name="last_name" class="finput" placeholder="Last name" value="{{ old('last_name') }}" required>
            </div>
            <div class="fgroup">
              <label class="flabel"><i class="fas fa-envelope"></i> Email Address</label>
              <input type="email" name="email" class="finput" placeholder="your@email.com" value="{{ old('email') }}" required>
            </div>
            <div class="fgroup">
              <label class="flabel"><i class="fas fa-phone"></i> Phone Number</label>
              <input type="tel" name="phone" class="finput" placeholder="+63 XXX XXX XXXX" value="{{ old('phone') }}" required>
            </div>
            <div class="fgroup form-full">
              <label class="flabel"><i class="fas fa-comment-alt"></i> Special Requests <span style="font-weight:400;color:#ccc;font-size:9px;">(optional)</span></label>
              <textarea name="special_requests" class="finput" rows="2" placeholder="Any special requests or notes...">{{ old('special_requests') }}</textarea>
            </div>
          </div>
          <div style="background:#f8f9fa;border:1.5px solid #e2e8f0;border-radius:10px;padding:14px 16px;margin-bottom:14px;">
            <label style="display:flex;align-items:flex-start;gap:10px;cursor:pointer;font-size:12px;color:#555;line-height:1.6;">
              <input type="checkbox" id="agreeTermsBook" required
                     style="margin-top:2px;width:16px;height:16px;accent-color:#2d7a4f;flex-shrink:0;">
              <span>
                I have read and agree to the <strong>Booking Terms &amp; Conditions</strong>:
                check-in is at 2:00 PM and check-out is at 12:00 PM;
                a minimum payment of 20% is required to confirm the reservation;
                <strong>bookings are on a first-pay, first-served basis</strong> — your reservation is only secured once payment is verified;
                cancellations must be made at least 24 hours before check-in;
                unpaid bookings within 3 days of check-in will be automatically cancelled;
                Casa Rafael reserves the right to modify or cancel bookings due to unforeseen circumstances.
              </span>
            </label>
          </div>
          <button type="submit" class="btn-submit" id="submitBtn">
            <i class="fas fa-credit-card"></i> Pay Now
          </button>
        </form>
      </div>
    </div><!-- /tabRoom -->

    <!-- EVENT TAB -->
    <div id="tabEvent" style="display:none;">
      <div class="step-panel active">
        @if(session('event_success'))
          <div class="alert alert-success"><i class="fas fa-check-circle" style="flex-shrink:0;margin-top:1px;"></i><div>{{ session('event_success') }}</div></div>
        @endif
        @if(session('event_error'))
          <div class="alert alert-danger"><i class="fas fa-exclamation-circle" style="flex-shrink:0;margin-top:1px;"></i><div>{{ session('event_error') }}</div></div>
        @endif
        @if($errors->has('event_date') || $errors->has('name'))
          <div class="alert alert-danger"><i class="fas fa-exclamation-circle" style="flex-shrink:0;margin-top:1px;"></i><div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div></div>
        @endif

        <!-- Step E1: Pick date & check -->
        <div id="eventStep1">
          <div class="frow" style="grid-template-columns:1fr 1fr auto;">
            <div class="fgroup">
              <label class="flabel"><i class="fas fa-calendar-alt"></i> Event Date</label>
              <input type="text" id="e_date" class="finput" placeholder="Select event date" readonly>
            </div>
            <div class="fgroup">
              <label class="flabel"><i class="fas fa-glass-cheers"></i> Event Type</label>
              <select id="e_type" class="finput">
                <option value="">Select event type</option>
                <option>Birthday / Celebration</option>
                <option>Corporate Seminar</option>
                <option>Wedding Reception</option>
                <option>Team Building</option>
                <option>Debut</option>
                <option>Other</option>
              </select>
            </div>
            <div class="fgroup">
              <button class="btn-check" id="btnEventCheck" onclick="checkEventAvail()" disabled>
                <i class="fas fa-search"></i> Check Availability
              </button>
            </div>
          </div>
          <div id="eventAvailResult" style="margin-top:14px;"></div>
        </div>

        <!-- Step E2: Hall card + booking form (hidden until available) -->
        <div id="eventStep2" style="display:none;">
          <div class="avail-header">
            <div>
              <h3 id="eventAvailTitle" style="color:#7ee8a2;font-size:16px;font-weight:800;"></h3>
              <div class="avail-sub" id="eventAvailSub"></div>
            </div>
            <button class="btn-back" onclick="resetEventStep()"><i class="fas fa-arrow-left"></i> Change Date</button>
          </div>

          <!-- Function Hall card -->
          <div class="avail-grid" style="margin-bottom:18px;">
            <div class="avail-card selected" style="cursor:default;">
              <div class="avail-thumb at-fh">
                <span class="avail-badge">Function Hall</span>
                <i class="fas fa-glass-cheers" style="color:#fff;font-size:32px;"></i>
              </div>
              <div class="avail-body">
                <h4 id="eFhName">Function Hall</h4>
                <div class="avail-tags">
                  <span><i class="fas fa-users"></i> Up to <span id="eFhCapacity">—</span> guests</span>
                  <span><i class="fas fa-clock"></i> 8:00 AM – 10:00 PM</span>
                </div>
                <div class="avail-footer">
                  <div class="avail-price">
                    <strong id="eFhRate">—</strong>
                    <small>per event day</small>
                  </div>
                  <span class="btn-sel" style="cursor:default;background:#1a5c38;">Available</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Booking form -->
          <form method="POST" action="{{ route('public.event.inquiry') }}" id="eventForm">
            @csrf
            <input type="hidden" name="event_date" id="f_event_date">
            <input type="hidden" name="event_type" id="f_event_type">
            <div class="form-grid">
              <div class="fgroup">
                <label class="flabel"><i class="fas fa-user"></i> Full Name</label>
                <input type="text" name="name" class="finput" placeholder="Your full name" value="{{ old('name') }}" required>
              </div>
              <div class="fgroup">
                <label class="flabel"><i class="fas fa-envelope"></i> Email</label>
                <input type="email" name="email" class="finput" placeholder="your@email.com" value="{{ old('email') }}" required>
              </div>
              <div class="fgroup">
                <label class="flabel"><i class="fas fa-phone"></i> Phone</label>
                <input type="tel" name="phone" class="finput" placeholder="+63 XXX XXX XXXX" value="{{ old('phone') }}" required>
              </div>
              <div class="fgroup">
                <label class="flabel"><i class="fas fa-users"></i> Expected Guests</label>
                <input type="number" name="guests" class="finput" placeholder="e.g. 50" min="1" max="1000" value="{{ old('guests') }}" required>
              </div>
              <div class="fgroup form-full">
                <label class="flabel"><i class="fas fa-comment-alt"></i> Additional Notes <span style="font-weight:400;color:rgba(255,255,255,.4);font-size:9px;">(optional)</span></label>
                <textarea name="message" class="finput" rows="2" placeholder="Setup preferences, catering needs, special requests...">{{ old('message') }}</textarea>
              </div>
            </div>
            <button type="submit" class="btn-submit"><i class="fas fa-calendar-check"></i> Book Function Hall</button>
          </form>
        </div>

      </div>
    </div>

  </div><!-- /widget -->
</div><!-- /widget-wrap -->

<!-- MAIN CONTENT -->
<div class="main">

  <!-- Rooms -->
  <div class="sec-head" id="rooms">
    <div><h2>Our Rooms &amp; Venues</h2><p>Choose from our selection of comfortable accommodations</p></div>
    <a href="#booking-widget">View all &rarr;</a>
  </div>
  <div class="rooms-grid">
    <div class="room-card">
      <div class="rc-thumb" tabindex="-1" onclick="openImgModal('{{ asset('img/Standard Twin.jpg') }}', 'Standard Twin')">
        <img src="{{ asset('img/Standard Twin.jpg') }}" alt="Standard Twin">
        <span class="img-zoom-hint"><i class="fas fa-search-plus"></i></span>
      </div>
      <div class="rc-body">
        <h3>Standard Twin</h3>
        <p>Perfect for friends traveling together or colleagues on a business trip! Enjoy your own space in a cozy and comfortable twin room, complete with two comfortable beds and all the essentials you need for a restful stay.</p>
        <div class="rc-meta"><span class="rc-tag"><i class="fas fa-user-friends"></i> 1&ndash;2 Guests</span><a href="#booking-widget" class="rc-btn">Book Now</a></div>
      </div>
    </div>
    <div class="room-card">
      <div class="rc-thumb" tabindex="-1" onclick="openImgModal('{{ asset('img/Standard Matrimonal.jpg') }}', 'Standard Matrimonial')">
        <img src="{{ asset('img/Standard Matrimonal.jpg') }}" alt="Standard Matrimonial">
        <span class="img-zoom-hint"><i class="fas fa-search-plus"></i></span>
      </div>
      <div class="rc-body">
        <h3>Standard Matrimonial</h3>
        <p>Planning a romantic getaway or just want a spacious bed for yourself? Our Matrimonial Room offers a comfortable queen-sized bed, a modern and clean atmosphere, and that unique tropical decor that will make you feel right at home.</p>
        <div class="rc-meta"><span class="rc-tag"><i class="fas fa-heart"></i> 1&ndash;2 Guests</span><a href="#booking-widget" class="rc-btn">Book Now</a></div>
      </div>
    </div>
    <div class="room-card">
      <div class="rc-thumb" tabindex="-1" onclick="openImgModal('{{ asset('img/Deluxe Room.jpg') }}', 'Deluxe Room')">
        <img src="{{ asset('img/Deluxe Room.jpg') }}" alt="Deluxe Room">
        <span class="img-zoom-hint"><i class="fas fa-search-plus"></i></span>
      </div>
      <div class="rc-body">
        <h3>Deluxe Room</h3>
        <p>For those who want a little extra luxury and space, our Deluxe Room is the ultimate choice! Relax in style with a large, comfortable bed, premium amenities, and stunning tropical wall art that sets the mood for a truly memorable stay.</p>
        <div class="rc-meta"><span class="rc-tag"><i class="fas fa-star"></i> 1&ndash;3 Guests</span><a href="#booking-widget" class="rc-btn">Book Now</a></div>
      </div>
    </div>
    <div class="room-card">
      <div class="rc-thumb" tabindex="-1" onclick="openImgModal('{{ asset('img/Function Hall.jpg') }}', 'Function Hall')">
        <img src="{{ asset('img/Function Hall.jpg') }}" alt="Function Hall">
        <span class="img-zoom-hint"><i class="fas fa-search-plus"></i></span>
      </div>
      <div class="rc-body">
        <h3>Function Hall</h3>
        <p>Versatile event space ideal for seminars, celebrations, and corporate gatherings.</p>
        <div class="rc-meta"><span class="rc-tag"><i class="fas fa-calendar-day"></i> Events &amp; Functions</span><a href="#booking-widget" class="rc-btn" onclick="switchToEventTab()">Book Event</a></div>
      </div>
    </div>
  </div>

  <!-- Promo strip -->
  <div class="promo-strip">
    <div class="promo-card pc-g"><div class="promo-inner"><span class="promo-tag">Best Deal</span><h3>Book Direct &amp; Save</h3><p>Best rates guaranteed. No hidden fees, free cancellation on most rooms.</p></div></div>
    <div class="promo-card pc-b"><div class="promo-inner"><span class="promo-tag">Events</span><h3>Function Hall Available</h3><p>Perfect for seminars, parties &amp; corporate events.</p></div></div>
    <div class="promo-card pc-p"><div class="promo-inner"><span class="promo-tag">Dine</span><h3>Restaurant Open Daily</h3><p>Breakfast, lunch &amp; dinner served fresh every day.</p></div></div>
  </div>

  <!-- Amenities -->
  <div class="sec-head"><div><h2>Amenities</h2><p>Everything you need for a comfortable stay</p></div></div>
  <div class="amenities-grid">
    <div class="amenity"><div class="amenity-icon"><i class="fas fa-wifi"></i></div><span>Free WiFi</span></div>
    <div class="amenity"><div class="amenity-icon"><i class="fas fa-parking"></i></div><span>Free Parking</span></div>
    <div class="amenity"><div class="amenity-icon"><i class="fas fa-snowflake"></i></div><span>Air Conditioning</span></div>
    <div class="amenity"><div class="amenity-icon"><i class="fas fa-concierge-bell"></i></div><span>24/7 Front Desk</span></div>
    <div class="amenity"><div class="amenity-icon"><i class="fas fa-utensils"></i></div><span>Restaurant</span></div>
    <div class="amenity"><div class="amenity-icon"><i class="fas fa-tv"></i></div><span>Cable TV</span></div>
  </div>

  <!-- Café Aida -->
  <div class="sec-head" id="dine">
    <div><h2>Café Aida</h2><p>Dine with us at Café Aida — great food, warm ambiance</p></div>
    <a href="https://www.Facebook.com/casarafaelinn" target="_blank" rel="noopener" class="sec-head-link"><i class="fab fa-facebook"></i> Follow us on Facebook</a>
  </div>
  <div class="cafe-grid">
    <div class="cafe-card">
      <div class="cafe-img-wrap" tabindex="-1" onclick="openImgModal('{{ asset('img/Cafe Aida.jpg') }}', 'Café Aida')">
        <img src="{{ asset('img/Cafe Aida.jpg') }}" alt="Café Aida">
        <span class="img-zoom-hint"><i class="fas fa-search-plus"></i></span>
      </div>
      <div class="cafe-body">
        <h3>Café Aida</h3>
        <p>Experience our cozy café atmosphere with delicious food and warm hospitality.</p>
        <a href="https://www.Facebook.com/casarafaelinn" target="_blank" rel="noopener" class="dine-fb-btn"><i class="fab fa-facebook"></i> View on Facebook</a>
      </div>
    </div>
    <div class="cafe-card">
      <div class="cafe-img-wrap" tabindex="-1" onclick="openImgModal('{{ asset('img/Cafe Aida 2.jpg') }}', 'Café Aida Dining')">
        <img src="{{ asset('img/Cafe Aida 2.jpg') }}" alt="Café Aida Dining">
        <span class="img-zoom-hint"><i class="fas fa-search-plus"></i></span>
      </div>
      <div class="cafe-body">
        <h3>Café Aida Dining</h3>
        <p>Enjoy our signature dishes and curated packages for every occasion.</p>
        <a href="https://www.Facebook.com/casarafaelinn" target="_blank" rel="noopener" class="dine-fb-btn"><i class="fab fa-facebook"></i> View on Facebook</a>
      </div>
    </div>
    <div class="cafe-card">
      <div class="cafe-img-wrap" tabindex="-1" onclick="openImgModal('{{ asset('img/Cafe Aida Package.jpg') }}', 'Café Aida Package')">
        <img src="{{ asset('img/Cafe Aida Package.jpg') }}" alt="Café Aida Package">
        <span class="img-zoom-hint"><i class="fas fa-search-plus"></i></span>
      </div>
      <div class="cafe-body">
        <h3>Café Aida Package</h3>
        <p>Enjoy our signature dining experience with curated packages for every occasion.</p>
        <a href="https://www.Facebook.com/casarafaelinn" target="_blank" rel="noopener" class="dine-fb-btn"><i class="fab fa-facebook"></i> View on Facebook</a>
      </div>
    </div>
    <div class="cafe-card">
      <div class="cafe-img-wrap" tabindex="-1" onclick="openImgModal('{{ asset('img/Cafe Aida Pack.jpg') }}', 'Café Aida Pack')">
        <img src="{{ asset('img/Cafe Aida Pack.jpg') }}" alt="Café Aida Pack">
        <span class="img-zoom-hint"><i class="fas fa-search-plus"></i></span>
      </div>
      <div class="cafe-body">
        <h3>Café Aida Pack</h3>
        <p>Celebrate your milestone with a special graduation package at Café Aida.</p>
        <a href="https://www.Facebook.com/casarafaelinn" target="_blank" rel="noopener" class="dine-fb-btn"><i class="fab fa-facebook"></i> View on Facebook</a>
      </div>
    </div>
  </div>

  <!-- Why Book With Us -->
  <div class="why-book-section">
    <div class="why-book-head">
      <div class="why-book-eyebrow"><i class="fas fa-thumbs-up"></i> Why Choose Us</div>
      <h2>Why Book With Us?</h2>
    </div>
    <div class="why-book-grid">
      <div class="why-book-card">
        <div class="why-book-icon"><i class="fas fa-shopping-bag"></i></div>
        <h3>Malls Galore</h3>
        <p>Just a 5-minute ride to all major shopping malls!</p>
      </div>
      <div class="why-book-card">
        <div class="why-book-icon"><i class="fas fa-briefcase"></i></div>
        <h3>Business District Access</h3>
        <p>Minutes away from key business hubs and government offices.</p>
      </div>
      <div class="why-book-card">
        <div class="why-book-icon"><i class="fas fa-graduation-cap"></i></div>
        <h3>Top Schools Nearby</h3>
        <p>Conveniently close to leading universities and colleges.</p>
      </div>
      <div class="why-book-card">
        <div class="why-book-icon"><i class="fas fa-utensils"></i></div>
        <h3>Dining &amp; Entertainment</h3>
        <p>Surrounded by the city's best restaurants, bars, and cafes.</p>
      </div>
    </div>
  </div>

  <!-- Location -->
  <div class="sec-head" id="location"><div><h2>Find Us</h2><p>Conveniently located and easy to reach</p></div></div>
  <div class="location-wrap">
    <div class="loc-map">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3959.3!2d125.1771079!3d6.112587!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zNsKwMDYnNDUuMyJOIDEyNcKwMTAnMzcuNiJF!5e0!3m2!1sen!2sph!4v1714000000000!5m2!1sen!2sph" 
        width="100%" 
        height="100%" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade" 
        title="Casa Rafael Business Inn and Events Place">
      </iframe>
      <a href="https://maps.app.goo.gl/rNjMhkzjHa4qxpnZA" target="_blank" rel="noopener" class="loc-map-btn"><i class="fas fa-directions"></i> Get Directions</a>
    </div>
    <div class="loc-details">
      <h2>Getting Here</h2>
      <div class="loc-item"><div class="loc-icon"><i class="fas fa-map-marker-alt"></i></div><div><strong>Address</strong><span>16 South Osmeña Avenue<br>Barangay Dadiangas South<br>General Santos City, 9500</span></div></div>
      <div class="loc-item"><div class="loc-icon"><i class="fas fa-phone"></i></div><div><strong>Phone</strong><span>0943 063 0512</span></div></div>
      <div class="loc-item"><div class="loc-icon"><i class="fas fa-envelope"></i></div><div><strong>Email</strong><span>casarafael.gensan@gmail.com</span></div></div>
      <div class="loc-item"><div class="loc-icon"><i class="fas fa-clock"></i></div><div><strong>Check-in / Check-out</strong><span>Check-in: 2:00 PM &nbsp;&middot;&nbsp; Check-out: 12:00 PM</span></div></div>
      <div class="loc-item"><div class="loc-icon"><i class="fas fa-car"></i></div><div><strong>Parking</strong><span>Free on-site parking for all guests</span></div></div>
      <div class="loc-item"><div class="loc-icon"><i class="fab fa-facebook"></i></div><div><strong>Facebook</strong><span><a href="https://facebook.com/casarafaelinn" target="_blank" rel="noopener" style="color:#2d7a4f;">facebook.com/casarafaelinn</a></span></div></div>
    </div>
  </div>



  <!-- Contact -->
  <div class="contact-strip" id="contact">
    <div><h2>Need Help? We&rsquo;re Here 24/7</h2><p>Reach out to our team for reservations, inquiries, or any assistance you need.</p></div>
    <div class="contact-btns">
      <a href="tel:+639430630512" class="btn-cw"><i class="fas fa-phone"></i> 0943 063 0512</a>
      <a href="mailto:casarafael.gensan@gmail.com" class="btn-co"><i class="fas fa-envelope"></i> casarafael.gensan@gmail.com</a>
      <a href="https://www.facebook.com/casarafaelinn" target="_blank" rel="noopener" class="btn-co"><i class="fab fa-facebook"></i> facebook.com/casarafaelinn</a>
    </div>
  </div>

</div><!-- /main -->

<!-- FOOTER -->
<footer class="footer">
  <div class="footer-inner">
    <div class="footer-grid">
      <div>
        <div class="footer-brand"><div class="footer-brand-box"><i class="fas fa-hotel"></i></div><div class="footer-brand-name">Casa Rafael<br><span style="font-weight:400;font-size:10px;color:rgba(255,255,255,.35);">Business Inn &amp; Events Place</span></div></div>
        <p class="footer-desc">Casa Rafael Business Inn is the answer for business and leisure traveler's need for affordable, comfortable yet adequately-equipped hotel accommodations.</p>
        <div class="footer-social"><a href="#"><i class="fab fa-facebook-f"></i></a><a href="#"><i class="fab fa-instagram"></i></a><a href="mailto:casarafael.gensan@gmail.com"><i class="fas fa-envelope"></i></a></div>
      </div>
      <div class="footer-col"><h4>Quick Links</h4><a href="#home">Home</a><a href="#rooms">Rooms</a><a href="#dine">Café Aida</a><a href="#location">Location</a></div>
      <div class="footer-col"><h4>Information</h4><a href="#contact">Contact Us</a><a href="{{ route('guest.login') }}">Guest Login</a><a href="{{ route('public.booking.form') }}">Online Booking</a></div>
      <div class="footer-col"><h4>Contact</h4><a href="tel:+639430630512"><i class="fas fa-phone" style="width:12px;"></i> 0943 063 0512</a><a href="mailto:casarafael.gensan@gmail.com"><i class="fas fa-envelope" style="width:12px;"></i> casarafael.gensan@gmail.com</a><a href="#location"><i class="fas fa-map-marker-alt" style="width:12px;"></i> View on Map</a></div>
    </div>
    <div class="footer-bottom">
      <span>&copy; {{ date('Y') }} Casa Rafael Business Inn and Events Place. All rights reserved.</span>
      <div style="display:flex;gap:12px;"><a href="#">Privacy Policy</a><a href="#">Terms of Use</a></div>
    </div>
  </div>
</footer>

<!-- IMAGE MODAL — placed outside all stacking contexts so it always renders on top -->
<div id="imgModal" class="img-modal" onclick="closeImgModal(event)">
  <div class="img-modal-box">
    <button class="img-modal-close" onclick="closeImgModal()">&times;</button>
    <img id="imgModalSrc" src="" alt="">
    <p id="imgModalCaption"></p>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr" defer></script>
<script src="{{ asset('js/book-room.js') }}" defer></script>
<script>
function openImgModal(src, caption) {
    document.getElementById('imgModalSrc').src = src;
    document.getElementById('imgModalCaption').textContent = caption;
    document.getElementById('imgModal').classList.add('active');
    document.body.style.overflow = 'hidden';
}
function closeImgModal(e) {
    if (e && e.target !== document.getElementById('imgModal') && !e.target.classList.contains('img-modal-close')) return;
    document.getElementById('imgModal').classList.remove('active');
    document.body.style.overflow = '';
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeImgModal({}); });

// Re-open event tab if redirected back after submission
@if(session('event_success') || $errors->has('name') || $errors->has('event_type'))
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.querySelector('.widget-tab[onclick*="event"]');
    if (btn) btn.click();
    document.querySelector('#booking-widget')?.scrollIntoView({behavior:'smooth'});
});
@endif

// Event availability check — init after DOM ready
document.addEventListener('DOMContentLoaded', function() {
    // Init flatpickr on event date
    if (typeof flatpickr !== 'undefined') {
        flatpickr('#e_date', {
            minDate: 'today',
            dateFormat: 'Y-m-d',
            disableMobile: true,
            onChange: updateEventCheckBtn,
        });
    } else {
        document.getElementById('e_date')?.addEventListener('change', updateEventCheckBtn);
    }
    document.getElementById('e_type')?.addEventListener('change', updateEventCheckBtn);
});

function updateEventCheckBtn() {
    const btn = document.getElementById('btnEventCheck');
    const date = document.getElementById('e_date')?.value;
    const type = document.getElementById('e_type')?.value;
    if (btn) btn.disabled = !date || !type;
}

function resetEventStep() {
    document.getElementById('eventStep1').style.display = '';
    document.getElementById('eventStep2').style.display = 'none';
    document.getElementById('eventAvailResult').innerHTML = '';
    const fp = document.getElementById('e_date')?._flatpickr;
    if (fp) fp.clear();
    const eType = document.getElementById('e_type');
    if (eType) eType.value = '';
    updateEventCheckBtn();
}

async function checkEventAvail() {
    const date = document.getElementById('e_date').value;
    const type = document.getElementById('e_type').value;
    if (!date || !type) return;

    const btn = document.getElementById('btnEventCheck');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Checking...';

    try {
        const res  = await fetch(`{{ route('public.event.check-availability') }}?event_date=${date}`);
        const data = await res.json();

        const resultEl = document.getElementById('eventAvailResult');

        if (!data.available) {
            resultEl.innerHTML = `<div class="alert alert-danger"><i class="fas fa-times-circle" style="flex-shrink:0;margin-top:1px;"></i><div>No function hall available on this date. Please choose another date.</div></div>`;
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-search"></i> Check Availability';
            return;
        }

        resultEl.innerHTML = '';
        const fmt = new Date(date + 'T00:00:00').toLocaleDateString('en-PH', {weekday:'long', year:'numeric', month:'long', day:'numeric'});
        document.getElementById('eventAvailTitle').textContent = 'Function Hall Available';
        document.getElementById('eventAvailSub').innerHTML = `<i class="fas fa-calendar-check"></i> ${fmt}`;
        document.getElementById('eFhName').textContent = data.name;
        document.getElementById('eFhCapacity').textContent = data.capacity ?? '—';
        document.getElementById('eFhRate').textContent = '₱' + Number(data.rate).toLocaleString('en-PH', {minimumFractionDigits:2});

        // Apply room image if available
        const thumb = document.querySelector('#eventStep2 .avail-thumb');
        if (thumb) {
            if (data.image) {
                thumb.style.backgroundImage = 'url(' + data.image + ')';
                thumb.style.backgroundSize = 'cover';
                thumb.style.backgroundPosition = 'center';
                const icon = thumb.querySelector('i');
                if (icon) icon.style.display = 'none';
            } else {
                thumb.style.backgroundImage = '';
                const icon = thumb.querySelector('i');
                if (icon) icon.style.display = '';
            }
        }
        document.getElementById('f_event_date').value = date;
        document.getElementById('f_event_type').value = type;

        document.getElementById('eventStep1').style.display = 'none';
        document.getElementById('eventStep2').style.display = '';
    } catch(e) {
        document.getElementById('eventAvailResult').innerHTML = `<div class="alert alert-danger"><i class="fas fa-times-circle" style="flex-shrink:0;margin-top:1px;"></i><div>Something went wrong. Please try again.</div></div>`;
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-search"></i> Check Availability';
    }
}
</script>
</body>
</html>
