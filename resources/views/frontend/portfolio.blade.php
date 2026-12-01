@extends('layouts.app')

@section('seo_page', 'portfolio')
@section('title', seo('portfolio', 'meta_title', 'Portfolio & Divisions - Green Top Global'))

@section('content')
<!-- Page Title -->
<section class="page-title" style="background-image: url('{{ asset('images/background/page-title-bg.jpg') }}');">
    <div class="auto-container">
        <div class="title-outer">
            <h1 class="title">Portfolio</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li>Portfolio</li>
            </ul>
        </div>
    </div>
</section>

<!-- Featured Projects / Portfolios Section -->
<section class="featured-projects py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
            <div>
                <div class="section-tag">FEATURED PORTFOLIOS</div>
                <h3 class="section-title">One Vision Multiple Ventures</h3>
            </div>
        </div>

        <div class="row g-4">
            @forelse($projects as $p)
                <div class="col-lg-4 col-md-6">
                    <div class="project-card h-100">
                        @if($p->thumbnail)
                            <img src="{{ media_url($p->thumbnail) }}" alt="{{ $p->project_name }}" style="height: 240px; object-fit: cover;">
                        @else
                            <img src="{{ asset('uploads/projects/69f5bfff901fe.webp') }}" alt="{{ $p->project_name }}" style="height: 240px; object-fit: cover;">
                        @endif

                        <div class="project-content">
                            <div class="project-icon">
                                <i class="fa-solid {{ str_contains($p->icon ?? '', 'fa-solid') ? trim(str_replace('fa-solid', '', $p->icon)) : ($p->icon ?: 'fa-building') }}"></i>
                            </div>

                            <div>
                                <h5><a href="{{ route('project.detail', $p->slug) }}">{{ $p->project_name }}</a></h5>
                                <span>{{ $p->project_type }} &bull; {{ $p->project_location }}</span>
                                <p class="text-muted small mt-2 mb-0">{{ Str::limit($p->short_description, 100) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted">No portfolios available at this moment.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
