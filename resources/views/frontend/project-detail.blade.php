@extends('layouts.app')

@section('seo_page', $project->slug)
@section('title', seo($project->slug, 'meta_title', $project->project_name . ' - Green Top Global'))

@push('styles')
<style>
.gallery {
    width: 100%;
    margin: 40px auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}
.gallery img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    border-radius: 10px;
    cursor: pointer;
    transition: 0.3s;
    display: block;
}
.gallery img:hover {
    transform: scale(1.03);
}
.custom-modal {
    position: fixed;
    inset: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.95);
    z-index: 999999;
    display: none;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}
.custom-modal.active {
    display: flex;
}
.modal-image {
    max-width: 90%;
    max-height: 90vh;
    object-fit: contain;
    user-select: none;
}
.close-btn {
    position: absolute;
    top: 20px;
    right: 30px;
    color: #fff;
    font-size: 45px;
    cursor: pointer;
    z-index: 1000;
    line-height: 1;
}
.nav-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 70px;
    height: 70px;
    border: none;
    background: rgba(255, 255, 255, 0.1);
    color: #fff;
    font-size: 50px;
    cursor: pointer;
    z-index: 1000;
    transition: 0.3s;
    backdrop-filter: blur(4px);
    border-radius: 50%;
}
.nav-btn:hover {
    background: rgba(255, 255, 255, 0.25);
}
.prev-btn { left: 20px; }
.next-btn { right: 20px; }
</style>
@endpush

@section('content')
<!-- Page Title Header -->
<section class="page-title" style="background-image: url('{{ $project->banner ? media_url($project->banner) : asset('images/background/service-details.jpg') }}');">
    <div class="auto-container">
        <div class="title-outer">
            <h1 class="title">{{ $project->project_name }}</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('portfolio') }}">Portfolio</a></li>
                <li>{{ $project->project_name }}</li>
            </ul>
        </div>
    </div>
</section>

<!-- Project Details Section -->
<section class="project-details pt-120 pb-50">
    <div class="container">
        <div class="row align-items-center">
            <!-- Left / Main Title & Overview Area -->
            <div class="{{ $project->slug === 'green-top-pest-control-cleaning' ? 'col-xl-7 col-lg-8' : 'col-xl-8 col-lg-8' }} mb-4 mb-lg-0">
                <div class="sec-title mb-40">
                    <h6 class="sub-title wow fadeInUp bg-transparent ps-0" data-wow-delay="00ms" data-wow-duration="1500ms">About The Portfolio</h6>
                    <h2 class="title mb-30 wow splt-txt" data-splitting>{{ $project->project_name }}</h2>
                    <p class="text wow fadeInUp" data-wow-delay="200ms" data-wow-duration="1500ms">{{ $project->short_description }}</p>
                </div>

                @if($project->website)
                    <div class="mb-4">
                        <a class="btn-two" target="_blank" href="{{ str_starts_with($project->website, 'http') ? $project->website : media_url($project->website) }}">
                            Download Profile <i class="fas fa-angle-right ms-1"></i>
                        </a>
                    </div>
                @endif
            </div>

            <!-- Certification Box (Displayed ONLY for Pest Control & Cleaning) -->
            @if($project->slug === 'green-top-pest-control-cleaning')
            <div class="col-xl-3 offset-xl-1 col-lg-4">
                <div class="project-details__content-right mt-0">
                    <div class="project-details__details-box rounded-0 text-center">
                        <img src="{{ asset('images/service/bpca.jpeg') }}" alt="BPCA Observer" class="mb-4 rounded-0 img-fluid d-block mx-auto" style="max-width: 100%; height: auto;">
                        <img src="{{ asset('images/service/npma.jpeg') }}" alt="NPMA Certified" class="rounded-0 img-fluid d-block mx-auto" style="max-width: 100%; height: auto;">
                    </div>
                </div>
            </div>
            @endif
        </div>

        <hr class="mt-4 mb-5 mb-lg-0">

        <!-- Rich Text Description -->
        <div class="project-details__content my-4">
            {!! $project->detail_text !!}
        </div>

        <!-- Gallery Photos -->
        @php
            $gallery = is_array($project->gallery) ? $project->gallery : (json_decode($project->gallery, true) ?? []);
        @endphp

        @if(!empty($gallery))
            <div class="mt-5">
                <h4 class="fw-bold mb-3">Project Showcase &amp; Gallery</h4>
                <div class="gallery">
                    @foreach($gallery as $img)
                        <img src="{{ media_url($img) }}" alt="{{ $project->project_name }}" class="gallery-img">
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Lightbox Modal -->
<div class="custom-modal" id="galleryModal">
    <span class="close-btn" id="closeModal">&times;</span>
    <button class="nav-btn prev-btn" id="prevBtn">&#10094;</button>
    <img src="" class="modal-image" id="modalImage">
    <button class="nav-btn next-btn" id="nextBtn">&#10095;</button>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('galleryModal');
        const modalImg = document.getElementById('modalImage');
        const closeBtn = document.getElementById('closeModal');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const images = Array.from(document.querySelectorAll('.gallery img'));
        let currentIndex = 0;

        if (images.length > 0) {
            images.forEach((img, index) => {
                img.addEventListener('click', () => {
                    currentIndex = index;
                    modalImg.src = img.src;
                    modal.classList.add('active');
                });
            });

            closeBtn.addEventListener('click', () => modal.classList.remove('active'));
            modal.addEventListener('click', (e) => {
                if (e.target === modal) modal.classList.remove('active');
            });

            prevBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                currentIndex = (currentIndex - 1 + images.length) % images.length;
                modalImg.src = images[currentIndex].src;
            });

            nextBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                currentIndex = (currentIndex + 1) % images.length;
                modalImg.src = images[currentIndex].src;
            });
        }
    });
</script>
@endpush
