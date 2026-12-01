@extends('layouts.app')

@section('seo_page', 'about')
@section('title', seo('about', 'meta_title', 'About Us - Green Top Global Contracting'))

@section('content')
<!-- Start Page Title -->
<section class="page-title" style="background-image: url('{{ asset('images/bg/page-title-bg.jpg') }}');">
  <div class="auto-container">
    <div class="title-outer">
      <ul class="page-breadcrumb">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li>About Us</li>
      </ul>
      <h1 class="title">About Us</h1>
    </div>
  </div>
</section>

<!-- Company Introduction -->
<section class="about-section-three pt-120 pb-120 history-section">
  <div class="container">
    <div class="row g-5 g-xxl-0">
      <div class="container" style="position:relative;z-index:2;">
        <h3>Green Top Contracting Company</h3>
        <p class="hero-lead">
          Green Top Contracting Company is a leading industrial contractor delivering comprehensive engineering and construction solutions. Our expertise spans civil, electrical, mechanical, piping, instrumentation, cathodic protection, IT solutions, pest control, and industrial cleaning services, enabling us to support complex projects across the oil &amp; gas, utilities, petrochemicals, and infrastructure sectors.
        </p>
        <p class="hero-lead">
          With over seven decades of industry experience, Green Top Contracting Company provides one of the region's most comprehensive integrated service portfolios, delivering end-to-end solutions with an unwavering commitment to quality, safety, innovation, and customer satisfaction.
        </p>
      </div>
      <div class="since-badge"><span>Since</span><span>1951</span></div>
    </div>
  </div>
</section>

<!-- Who We Are -->
<section class="about-section-three pt-120 pb-120">
  <div class="container">
    <div class="row g-5 g-xxl-0">
      <div class="col-xl-6 content-column">
        <div class="inner-column">
          <div class="sec-title">
            <h6 class="sub-title wow fadeInUp" data-wow-delay="00ms" data-wow-duration="1500ms">Who we are</h6>
            <h3 class="title wow splt-txt" data-splitting>Delivering Excellence Across Saudi Arabia</h3>
          </div>
          <div class="about-block-three mt-20">
            <div class="row g-0">
              <div class="col-sm-12 wow fadeInLeft" data-wow-delay="200ms" data-wow-duration="1500ms">
                <div class="content-bo">
                  <p class="text mt-30 wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">
                    <b>Green Top Contracting Company</b> is a trusted industrial contracting company based in <b>Al Khobar</b>, Saudi Arabia. We deliver reliable engineering and facility solutions across the Kingdom, specializing in Civil, Electrical, Mechanical, IT, Maintenance, Pest Termite Control, and Cleaning Services, with a commitment to quality, safety, and customer satisfaction.
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-xl-6 image-column">
        <div class="inner-column">
          <div class="row g-0">
            <div class="col-md-12">
              <div class="comment">
                <p class="comment-text">"We value commitment, integrity, employee morale, and loyalty — embracing the spirit of innovation that transforms our vision into reality."</p>
                <p class="panel-author">— Green Top Vision Statement</p>
              </div>
            </div>
          </div>
          <div class="row g-0 mt-50">
            <div class="col-md-12">
              <div class="labels">
                <label>ISO 9001 : 2015</label>
                <label>ISO 14001 : 2015</label>
                <label>ISO 45001 : 2018</label>
                <label>Aramco Approved</label>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Vision, Mission & Goals -->
<section class="growth-section pt-120 pb-120" style="background-image: url('{{ asset('images/bg/growth-bg.jpg') }}'); background-size: cover; background-position: center;">
  <div class="container">
    <div class="sec-title pb-50 mb-50">
      <h6 class="sub-title text-white">Our Purpose</h6>
      <div class="flex-content">
        <h3 class="title text-white">Vision, Mission &amp; Goals</h3>
      </div>
    </div>
    <div class="row g-5">
      <div class="col-md-4">
        <div class="growth-block1">
          <h4 class="title">Vision</h4>
          <p class="text">To be the most preferred vendor within our service range, delivering value-added solutions through commitment, integrity, and innovation.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="growth-block1">
          <h4 class="title">Mission</h4>
          <p class="text">
            <ul>
              <li>Excellence and innovation in every project</li>
              <li>Safety and environmental responsibility</li>
              <li>Sustainable, profitable growth</li>
              <li>Attract and reward top talent</li>
            </ul>
          </p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="growth-block1">
          <h4 class="title">Goals</h4>
          <p class="text">
            <ul>
              <li>On-time project delivery</li>
              <li>100% client satisfaction</li>
              <li>Professional approach always</li>
              <li>Continuous improvement</li>
            </ul>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Timeline Journey (Dynamic from Milestones in Admin) -->
<section class="process-section-four pt-120 pb-120 timeline-section">
  <div class="container">
    <div class="outer-box">
      <div class="sec-title center mb-50">
        <h6 class="sub-title">Our Journey</h6>
        <h3 class="title">Ensure the success of your business venture.</h3>
      </div>
      <div class="timeline">
        @foreach($milestones as $index => $m)
          <div class="timeline-item {{ $index % 2 === 0 ? 'right' : 'left' }}">
            <div class="timeline-dot"></div>
            <div class="timeline-content">
              <div class="year">{{ $m->year }}</div>
              <h3 class="milestone-title">{{ $m->title }}</h3>
              <p class="milestone-desc">{{ $m->description }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>
</section>

<!-- Partners & Registrations -->
<section class="processing-section pt-70 pb-70">
  <div class="container">
    <div class="sec-title center mb-50">
      <h6 class="sub-title">Our Partners</h6>
      <h3 class="title">Trusted by industry leaders</h3>
    </div>
    <p class="section-body text-center">Registered vendors with the Kingdom's most prestigious organizations — proof of our quality and technical capability.</p>
    <div class="clients-wrapper">
      <div class="row g-4 mt-4 text-center justify-content-center">
        <div class="col-md-10">
          <div class="d-flex flex-wrap gap-2 justify-content-center">
            <span class="client-pill">Saudi Aramco</span>
            <span class="client-pill">Saudi Electricity Company</span>
            <span class="client-pill">SABIC</span>
            <span class="client-pill">Petrokemya</span>
            <span class="client-pill">MAADEN</span>
            <span class="client-pill">NESMA</span>
            <span class="client-pill">El-Seif</span>
            <span class="client-pill">KBR</span>
            <span class="client-pill">L&amp;T Energy Hydrocarbon</span>
            <span class="client-pill">Samsung Engineering</span>
            <span class="client-pill">Hyundai E&amp;C</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
