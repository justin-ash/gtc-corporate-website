@extends('layouts.app')

@section('seo_page', 'home')
@section('title', seo('home', 'meta_title', 'Green Top - Industrial Construction, IT Infrastructure & Engineering KSA'))

@section('content')
<!-- Hero Section (Dynamic Banners from Admin) -->
<section class="hero-section position-relative">
  <div id="heroBannerSlider" class="carousel slide" data-bs-ride="carousel">
    <!-- Indicators -->
    <div class="carousel-indicators">
      @foreach($banners as $index => $banner)
        <button type="button" data-bs-target="#heroBannerSlider" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}"></button>
      @endforeach
    </div>

    <div class="carousel-inner">
      @forelse($banners as $index => $banner)
        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
          <div class="container-fluid px-lg-5">
            <div class="row align-items-center">
              <div class="col-lg-5 mb-5 mb-lg-0">
                <div class="hero-content ps-lg-5">
                  <h1 class="fw-bold display-4 mb-4">
                    {{ $banner->main_title }}
                  </h1>
                  @if(!empty($banner->title))
                    <p class="lead text-muted mb-4">
                      {{ $banner->title }}
                    </p>
                  @endif
                  <div class="d-flex flex-wrap gap-3">
                    @php
                      $bannerBtnLink = $banner->button_link ?: route('services');
                      if ($bannerBtnLink === 'our-expertise' || $bannerBtnLink === 'our-expertise.html') {
                          $bannerBtnLink = route('services');
                      } elseif (!str_starts_with($bannerBtnLink, '/') && !str_starts_with($bannerBtnLink, 'http') && !str_starts_with($bannerBtnLink, '#')) {
                          $bannerBtnLink = '/' . ltrim($bannerBtnLink, '/');
                      }
                    @endphp
                    <a href="{{ $bannerBtnLink }}" class="btn btn-success btn-lg px-4">
                      {{ $banner->button_text ?: 'Explore Our Solutions >' }}
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-success btn-lg px-4">
                      Contact Us
                    </a>
                  </div>
                </div>
              </div>

              <div class="col-lg-7">
                <div class="hero-image-wrapper">
                  <img src="{{ media_url($banner->image) }}" class="img-fluid hero-image" alt="{{ $banner->main_title }}">
                </div>
              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="carousel-item active">
          <div class="container-fluid px-lg-5">
            <div class="row align-items-center">
              <div class="col-lg-5 mb-5 mb-lg-0">
                <div class="hero-content ps-lg-5">
                  <h1 class="fw-bold display-4 mb-4">Green Top Contracting</h1>
                  <p class="lead text-muted mb-4">A Unit Of Green Top Health Education and Development Trust</p>
                  <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('services') }}" class="btn btn-success btn-lg px-4">Explore Our Solutions &gt;</a>
                    <a href="{{ route('contact') }}" class="btn btn-outline-success btn-lg px-4">Contact Us</a>
                  </div>
                </div>
              </div>
              <div class="col-lg-7">
                <img src="{{ asset('uploads/testimonails/6a01e06b79af1.webp') }}" class="img-fluid hero-image" alt="Green Top">
              </div>
            </div>
          </div>
        </div>
      @endforelse
    </div>

    <!-- Navigation -->
    <button class="carousel-control-prev" type="button" data-bs-target="#heroBannerSlider" data-bs-slide="prev">
      <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroBannerSlider" data-bs-slide="next">
      <span class="carousel-control-next-icon"></span>
    </button>
  </div>

  <!-- Stats Box -->
  <div class="stats-card shadow-lg">
    <div class="row g-0">
      <div class="col-md-4 col-6">
        <div class="stat-item">
          <i class="fa-solid fa-shield-halved"></i>
          <div>
            <h3>50+</h3>
            <p>Years of Experience</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 col-6">
        <div class="stat-item">
          <i class="fa-solid fa-briefcase"></i>
          <div>
            <h3>100+</h3>
            <p>Happy Clients</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 col-6">
        <div class="stat-item border-end-0">
          <i class="fa-solid fa-users"></i>
          <div>
            <h3>100%</h3>
            <p>Client Commitment</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- About Section -->
<section class="about-section pt-80 pb-80 paralax__animation">
  <div class="container">
    <div class="row">
      <div class="col-lg-4 content-column">
        <div class="inner-column">
          <div class="content-box">
            <div class="sec-title">
              <div class="section-tag">ABOUT US</div>
              <h3 class="title wow splt-txt" data-splitting> Trusted Excellence Since 1951</h3>
              <p class="text wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                <b>Green Top Contracting Company is a trusted multi-disciplinary contractor providing integrated engineering, construction, and industrial support services across Saudi Arabia.</b> Backed by experienced professionals and a commitment to quality, safety, and innovation, we deliver reliable solutions for the oil &amp; gas, petrochemical, utilities, and infrastructure sectors.
              </p>
              <div class="pt-20">
                <a class="btn-common" href="{{ route('about') }}">Learn More about Us <i class="fa-solid fa-arrow-right"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-4 image-column wow fadeInRight" data-wow-delay="200ms" data-wow-duration="1500ms">
        <div class="inner-column">
          <div data-depth="0.01" class="image1 overlay-anim">
            <img src="{{ asset('images/about/about-image2.jpg') }}" alt="About Green Top">
          </div>
        </div>
      </div>

      <div class="col-lg-4 content-column">
        <div class="inner-column">
          <div class="content-box">
            <div class="about-block wow fadeInLeft" data-wow-delay="00ms" data-wow-duration="1500ms">
              <div class="inner-box">
                <div class="icon">
                  <i class="fa-solid fa-award fa-2x text-success"></i>
                </div>
                <div class="content">
                  <h4 class="title">Industry Expertise You Can Rely On</h4>
                  <p class="text">Delivering integrated engineering, industrial construction, and infrastructure solutions backed by decades of experience.</p>
                </div>
              </div>
            </div>

            <div class="about-block wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">
              <div class="inner-box">
                <div class="icon">
                  <i class="fa-solid fa-check-double fa-2x text-success"></i>
                </div>
                <div class="content">
                  <h4 class="title">End-to-End Project Excellence</h4>
                  <p class="text">From concept to completion, we ensure seamless execution, on-time delivery, and reliable performance across every project.</p>
                </div>
              </div>
            </div>
          </div>

          <div class="progress mt-30">
            <div class="progress-single">
              <h5 class="progress-title">Business Success</h5>
              <div class="bar">
                <div class="bar-inner count-bar" data-percent="88%">
                  <div class="count-text">88%</div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Our Companies / Solutions Section (Dynamic from Projects in Admin) -->
<section class="solutions-section">
  <div class="container">
    <div class="section-header">
      <div>
        <div class="section-tag">OUR COMPANIES</div>
        <h3 class="section-title">End-to-End Solutions for Every Challenge</h3>
      </div>
    </div>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-4">
      @foreach($projects as $p)
        <div class="col">
          <div class="solution-card h-100">
            <div class="solution-icon">
              <i class="fa-solid {{ str_contains($p->icon ?? '', 'fa-solid') ? trim(str_replace('fa-solid', '', $p->icon)) : ($p->icon ?: 'fa-building') }}"></i>
            </div>
            <h4>{{ $p->project_name }}</h4>
            <p>{{ $p->short_description }}</p>
            <a href="{{ route('project.detail', $p->slug) }}" class="card-arrow">
              <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- Featured Portfolios Section -->
<section class="featured-projects py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
      <div>
        <div class="section-tag">FEATURED PORTFOLIO</div>
        <h3 class="section-title">One Vision Multiple Ventures</h3>
      </div>
      <a href="{{ route('portfolio') }}" class="view-projects">
        View All Portfolio <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>

    <div class="row g-4">
      @foreach($projects->take(4) as $fp)
        <div class="col-lg-3 col-md-6">
          <div class="project-card">
            @if($fp->thumbnail)
              <img src="{{ media_url($fp->thumbnail) }}" alt="{{ $fp->project_name }}">
            @else
              <img src="{{ asset('uploads/projects/69f5bfff901fe.webp') }}" alt="{{ $fp->project_name }}">
            @endif
            <div class="project-content">
              <div class="project-icon">
                <i class="fa-solid {{ str_contains($fp->icon ?? '', 'fa-solid') ? trim(str_replace('fa-solid', '', $fp->icon)) : ($fp->icon ?: 'fa-building') }}"></i>
              </div>
              <div class="project-details">
                <h5 class="title"><a href="{{ route('project.detail', $fp->slug) }}">{{ $fp->project_name }}</a></h5>
                <div class="project-info">{{ $fp->project_type }}</div>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

<!-- Why Choose Us Section -->
<section class="choose-section pt-40 pb-70">
  <div class="container">
    <div class="row g-4">
      <div class="col-xl-4 content-column">
        <div class="inner-column">
          <div class="sec-title mb-30">
            <div class="section-tag">WHY CHOOSE US</div>
            <h3 class="title wow splt-txt" data-splitting>we handle complexity.<br> Your focus on growth.</h3>
          </div>

          <div class="choose-tab">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true"> About Us</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false"> Our Mission</button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab" aria-controls="contact" aria-selected="false"> Our Vision</button>
              </li>
            </ul>
          </div>

          <div class="tab-content mt-30" id="myTabContent">
            <div class="tab-pane fade show active" id="home" role="tabpanel">
              <div class="content-box">
                <p class="text"><b>Green Top is a leading multi-disciplinary contractor in Saudi Arabia, delivering high-performance engineering and industrial solutions across the Kingdom.</b> We combine extensive industry expertise with international quality standards to execute every project with precision, safety, efficiency, and long-term value.</p>
                <br>
                <a href="{{ route('about') }}" class="btn-two">Discover More</a>
              </div>
            </div>
            <div class="tab-pane fade" id="profile" role="tabpanel">
              <div class="content-box">
                <p class="text">To deliver cost-effective, high-quality industrial solutions through technical innovation and a steadfast commitment to safety and environmental standards.</p>
                <br>
                <a href="{{ route('about') }}" class="btn-two">Discover More</a>
              </div>
            </div>
            <div class="tab-pane fade" id="contact" role="tabpanel">
              <div class="content-box">
                <p class="text">To be the preferred multi-disciplinary contractor in the GCC, recognized for integrity, reliability, and technical precision.</p>
                <br>
                <a href="{{ route('about') }}" class="btn-two">Discover More</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-xl-1"></div>

      <div class="col-xl-7 image-column">
        <div class="experience-card">
          <div class="experience-left">
            <div class="stat-block">
              <div class="pie-graph">
                <div class="graph-outer">
                  <input type="text" class="dial" data-fgColor="#000" data-bgColor="#FFFFFF33" data-width="70" data-height="70" data-linecap="normal" value="70">
                </div>
                <i class="fa-solid icon fa-arrow-up-right"></i>
              </div>
              <div>
                <h3>50+</h3>
                <p>Years of Experience</p>
              </div>
            </div>
            <div class="divider"></div>
            <div class="stat-block">
              <div class="pie-graph">
                <div class="graph-outer">
                  <input type="text" class="dial" data-fgColor="#000" data-bgColor="#FFFFFF33" data-width="70" data-height="70" data-linecap="normal" value="90">
                </div>
                <i class="fa-solid icon fa-arrow-up-right"></i>
              </div>
              <div>
                <h3>100+</h3>
                <p>Happy Clients</p>
              </div>
            </div>
          </div>
          <div class="experience-right">
            <img src="{{ asset('images/choose/choose-image1.png') }}" alt="Construction Excellence">
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Approach Section -->
<section class="processing-section pt-20 pb-20">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4 right-bar">
        <div class="process-block">
          <div class="sec-title mb-10">OUR APPROACH</div>
          <h3>Delivering Connections.<br>Delivering Confidence.</h3>
          <p>Collaboration, solutions, and integrity at the core of every successful partnership.</p>
          <a class="btn btn-one" href="{{ route('contact') }}">Work With us <i class="fa-solid fa-arrow-right"></i></a>
        </div>
      </div>
      <div class="col-md-2 right-bar">
        <div class="process-block">
          <div class="inner-box">
            <div class="icon"><i class="fa-solid fa-shield-halved"></i></div>
            <h4 class="title">Reliable solution</h4>
            <p>Delivering safe, innovative and effective solutions.</p>
          </div>
        </div>
      </div>
      <div class="col-md-2 right-bar">
        <div class="process-block">
          <div class="inner-box">
            <div class="icon"><i class="fa-solid fa-award"></i></div>
            <h4 class="title">Expertise you can trust</h4>
            <p>Proven track record across critical regional projects.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 fade-image-box">
        <img class="img-fluid" src="{{ asset('images/bg/growth-bg.jpg') }}" alt="Team Meeting">
        <div class="process-block content-box1">
          <div class="inner-box">
            <div class="icon"><i class="fa-solid fa-leaf"></i></div>
            <h4 class="title">Sustainable solutions</h4>
            <p>Environmentally conscious industrial operations.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Trusted By Section -->
<section class="choose-section pt-20 pb-20">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-2">
        <p class="fw-bold mb-0">TRUSTED BY <br> LEADING ORGANIZATIONS</p>
      </div>
      <div class="col-md-10">
        <div class="outer-box">
          <div class="logo-slider">
            <div class="logo-slide-track">
              <div class="logo-slide"><img src="{{ asset('images/logos/a.jpeg') }}"></div>
              <div class="logo-slide"><img src="{{ asset('images/logos/b.jpeg') }}"></div>
              <div class="logo-slide"><img src="{{ asset('images/logos/c.jpeg') }}"></div>
              <div class="logo-slide"><img src="{{ asset('images/logos/d.jpeg') }}"></div>
              <div class="logo-slide"><img src="{{ asset('images/logos/e.jpeg') }}"></div>
              <div class="logo-slide"><img src="{{ asset('images/logos/f.png') }}"></div>
              <div class="logo-slide"><img src="{{ asset('images/logos/g.png') }}"></div>
              <div class="logo-slide"><img src="{{ asset('images/logos/h.png') }}"></div>
              <div class="logo-slide"><img src="{{ asset('images/logos/i.png') }}"></div>
              <div class="logo-slide"><img src="{{ asset('images/logos/j.png') }}"></div>
              <div class="logo-slide"><img src="{{ asset('images/logos/k.png') }}"></div>
              <div class="logo-slide"><img src="{{ asset('images/logos/l.png') }}"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
