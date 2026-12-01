@extends('layouts.app')

@section('seo_page', 'services')
@section('title', seo('services', 'meta_title', 'Our Expertise & Solutions - Green Top Global'))

@section('content')
<!-- Page Title -->
<section class="page-title" style="background-image: url('{{ asset('images/background/service-details.jpg') }}');">
    <div class="auto-container">
        <div class="title-outer">
            <h1 class="title">Our Expertise</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>Our Expertise</li>
            </ul>
        </div>
    </div>
</section>

<!-- Company Overview -->
<section class="about-section-three pt-120 pb-120">
    <div class="container">
        <div class="row g-5 g-xxl-0">
            <div class="container" style="position:relative;z-index:2;">
                <div class="sec-title">
                    <h6 class="sub-title">COMPANY OVERVIEW</h6>
                </div>
                <h3>Trusted Excellence. Proven Performance.</h3>
                <p class="hero-lead"><b>Green Top</b> is a leading multi-disciplinary contractor in the Kingdom of Saudi Arabia, delivering high-performance engineering, construction, and industrial solutions across a wide range of sectors. Backed by extensive industry expertise and a commitment to international quality standards, we provide reliable and innovative solutions tailored to our clients' needs.</p>
                <p class="hero-lead">Every project is executed with precision, safety, and efficiency, ensuring exceptional quality and long-term value from concept through to successful completion.</p>
            </div>
        </div>
    </div>
</section>

<!-- Accreditations & Certifications -->
<section class="growth-section pt-120 pb-120" style="background-image: url('{{ asset('images/bg/growth-bg.jpg') }}'); background-size: cover;">
    <div class="container">
        <div class="sec-title pb-50 mb-50">
            <h6 class="sub-title text-white">Accreditations and Approvals</h6>
            <div class="flex-content">
                <h3 class="title text-white">Certifications</h3>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <table class="table growth-block1 table-bordered text-white">
                    <tbody>
                        <tr>
                            <td class="fw-bold p-3">ISO 9001 : 2015</td>
                            <td class="p-3">Quality Management System</td>
                        </tr>
                        <tr>
                            <td class="fw-bold p-3">ISO 14001 : 2015</td>
                            <td class="p-3">Environmental Management System</td>
                        </tr>
                        <tr>
                            <td class="fw-bold p-3">ISO 45001 : 2018</td>
                            <td class="p-3">Occupational Health and Safety Management System</td>
                        </tr>
                        <tr>
                            <td class="fw-bold p-3">Aramco Approved</td>
                            <td class="p-3">Saudi Aramco Vendor Qualification</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- Services Section (Dynamic from Database) -->
<section class="services-section">
    <div class="container">
        <div class="section-heading mb-5">
            <div class="sec-title">
                <h6 class="sub-title">OUR COMPANIES &amp; CAPABILITIES</h6>
            </div>
            <h3>Specialized Disciplines. Unified Group.</h3>
            <p>
                Each division operates with dedicated expertise, specialized equipment, and fully qualified teams — delivering end-to-end project excellence across every sector.
            </p>
        </div>

        @foreach($services as $index => $s)
            <div class="service-card">
                <div class="row g-0 align-items-center {{ $index % 2 === 0 ? 'flex-lg-row-reverse' : '' }}">
                    @if($s->thumbnail_path)
                        <div class="col-lg-4">
                            <img src="{{ media_url($s->thumbnail_path) }}" alt="{{ $s->title }}" class="service-image">
                        </div>
                    @endif
                    <div class="{{ $s->thumbnail_path ? 'col-lg-8' : 'col-lg-12' }}">
                        <div class="service-content">
                            <h4 class="service-title">{{ $s->title }}</h4>
                            <div class="service-line"></div>
                            <p class="service-description">
                                {{ $s->description ?: $s->short_description }}
                            </p>
                            @if($s->key_areas)
                                <div class="key-areas mb-3">
                                    <strong>Key Focus Areas:</strong> {{ $s->key_areas }}
                                </div>
                            @endif
                            @if($s->link)
                                <a href="{{ $s->link }}" class="service-btn">
                                    Learn More <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
