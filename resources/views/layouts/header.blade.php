<!-- Main Header-->
<header class="main-header header-style-one">
  <!-- Main box -->
  <div class="main-box">
    <div class="logo-box">
      <div class="logo">
        <a href="{{ route('home') }}">
          <img src="{{ media_url(setting('logo', 'uploads/settings/logo.png')) }}" alt="{{ setting('app_name', 'Green Top Global') }}" title="{{ setting('app_name', 'Green Top') }}" style="max-height: 64px; height: 64px; width: auto; object-fit: contain;">
        </a>
      </div>
    </div>

    <!--Nav Box-->
    <div class="nav-outer">
      <nav class="main-menu">
        <ul class="navigation">
          <li class="{{ request()->routeIs('home') ? 'current' : '' }}"><a href="{{ route('home') }}">Home</a></li>
          <li class="{{ request()->routeIs('about') ? 'current' : '' }}"><a href="{{ route('about') }}">About Us</a></li>

          <li class="dropdown {{ request()->routeIs('services') || request()->routeIs('project.detail') ? 'current' : '' }}">
            <a href="{{ route('services') }}">Our Expertise</a>
            <ul>
              @php
                $headerProjects = \App\Models\Project::where('is_active', 1)->get();
              @endphp
              @foreach($headerProjects as $hp)
                <li><a href="{{ route('project.detail', $hp->slug) }}">{{ $hp->project_name }}</a></li>
              @endforeach
            </ul>
          </li>

          <li class="{{ request()->routeIs('gallery') ? 'current' : '' }}"><a href="{{ route('gallery') }}">Gallery</a></li>
          <li class="{{ request()->routeIs('contact') ? 'current' : '' }}"><a href="{{ route('contact') }}">Contact</a></li>
        </ul>
      </nav>
      <!-- Main Menu End-->
    </div>

    <div class="outer-box">
      <div class="info-box">
        <a class="call-info" href="tel:{{ setting('phone', '+966 57 0075 993') }}">
          <i class="fa-solid fa-phone ring__animation"></i>
          <span class="phone-num">{{ setting('phone', '+966 57 0075 993') }}</span>
        </a>
        <a class="btn-two" href="{{ route('contact') }}">Contact Now</a>
      </div>
      <div class="mobile-nav-toggler d-block d-lg-none"><i class="icon lnr-icon-bars"></i></div>
      <!-- Mobile Nav toggler -->
    </div>
  </div>

  <div class="auto-container">
    <!-- Mobile Menu  -->
    <div class="mobile-menu">
      <div class="menu-backdrop"></div>
      <nav class="menu-box">
        <div class="upper-box">
          <div class="nav-logo">
            <a href="{{ route('home') }}">
              <img src="{{ media_url(setting('logo', 'uploads/settings/logo.png')) }}" alt="{{ setting('app_name', 'Green Top') }}">
            </a>
          </div>
          <div class="close-btn"><i class="icon fa fa-times"></i></div>
        </div>
        <ul class="navigation clearfix d-block d-lg-none">
          <!-- Populated by script.js -->
        </ul>
        <div class="content-box d-none d-lg-block">
          <h4 class="title">{{ widget('SIDEBAR_ABOUT', 'title', 'About Us') }}</h4>
          <p class="text">{{ widget('SIDEBAR_ABOUT', 'description', 'GT is the go-to hub for early adopters and innovation enthusiasts, offering cutting technology widely.') }}</p>
        </div>
        <ul class="contact-list-one">
          <li>
            <div class="contact-info-box">
              <i class="icon lnr-icon-phone-handset"></i>
              <span class="title">Call Now</span>
              <a href="tel:{{ setting('phone', '+966 57 0075 993') }}">{{ setting('phone', '+966 57 0075 993') }}</a>
            </div>
          </li>
          <li>
            <div class="contact-info-box">
              <span class="icon lnr-icon-envelope1"></span>
              <span class="title">Send Email</span>
              <a href="mailto:{{ setting('email', 'info@greentopindia.com') }}">{{ setting('email', 'info@greentopindia.com') }}</a>
            </div>
          </li>
          <li>
            <div class="contact-info-box">
              <span class="icon lnr-icon-clock"></span>
              <span class="title">Working Time</span>
              <h5 class="time">{{ setting('working_hours', '08 : 00 AM - 05 : 00 PM') }}</h5>
            </div>
          </li>
        </ul>
        <ul class="social-links">
          @if(setting('facebook'))<li><a href="{{ setting('facebook') }}" target="_blank"><i class="fa-brands fa-facebook-f"></i></a></li>@endif
          @if(setting('instagram'))<li><a href="{{ setting('instagram') }}" target="_blank"><i class="fa-brands fa-instagram"></i></a></li>@endif
          @if(setting('twitter'))<li><a href="{{ setting('twitter') }}" target="_blank" aria-label="X"><i class="fa-brands fa-x-twitter"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="13" height="13" fill="currentColor" style="display:inline-block; vertical-align:-0.125em;"><path d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z"/></svg></i></a></li>@endif
          @if(setting('linkedin'))<li><a href="{{ setting('linkedin') }}" target="_blank"><i class="fa-brands fa-linkedin-in"></i></a></li>@endif
        </ul>
      </nav>
    </div>
    <!-- End Mobile Menu -->

    <!-- Header Search -->
    <div class="search-popup">
      <span class="search-back-drop"></span>
      <button class="close-search"><span class="fa fa-times"></span></button>
      <div class="search-inner">
        <form method="get" action="{{ route('portfolio') }}">
          <div class="form-group">
            <input type="search" name="search" value="" placeholder="Search..." required="">
            <button type="submit"><i class="fa fa-search"></i></button>
          </div>
        </form>
      </div>
    </div>
    <!-- End Header Search -->

    <!-- Sticky Header  -->
    <div class="sticky-header">
      <div class="auto-container">
        <div class="inner-container">
          <!--Logo-->
          <div class="logo">
            <a href="{{ route('home') }}" title=""><img src="{{ media_url(setting('logo', 'uploads/settings/logo.png')) }}" alt="" title=""></a>
          </div>

          <!--Right Col-->
          <div class="nav-outer">
            <!-- Main Menu -->
            <nav class="main-menu">
              <div class="navbar-collapse show collapse clearfix">
                <ul class="navigation clearfix">
                  <!--Kept empty for JS clone-->
                </ul>
              </div>
            </nav>
            <!-- Main Menu End-->

            <!--Mobile Navigation Toggler-->
            <div class="mobile-nav-toggler"><span class="icon lnr-icon-bars"></span></div>
          </div>
        </div>
      </div>
    </div>
    <!-- End Sticky Menu -->
  </div>
</header>
<!--End Main Header -->
