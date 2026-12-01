@extends('layouts.app')

@section('content')
<!-- Start main-content -->
<section class="page-title" style="background-image: url('{{ asset('images/background/page-title-bg.jpg') }}');">
    <div class="auto-container">
        <div class="title-outer">
            <h1 class="title">Gallery</h1>
            <ul class="page-breadcrumb">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li>Gallery</li>
            </ul>
        </div>
    </div>
</section>
<!-- end main-content -->

<section class="project-gallery py-5">
    <div class="container">
        <div class="section-title mb-5">
            <h4 class="subtitle mb-20">PROJECT GALLERY</h4>
            <h2>{!! widget('gallery_title', 'Our Project Gallery') !!}</h2>
            <p>{!! widget('gallery_description', 'Explore completed projects across infrastructure, protection and communication networks.') !!}</p>
        </div>

        <!-- POWER -->
        <div class="gallery-section category-block" data-category="power">
            <div class="row g-4 align-items-start">
                <div class="col-xl-3 col-lg-4">
                    <div class="category-info">
                        <div class="icon-circle">
                            <i class="fa-solid fa-tower-broadcast"></i>
                        </div>
                        <h3>Over Head Power Lines (OHPL)</h3>
                        <p>Reliable power transmission solutions across the Kingdom.</p>
                    </div>
                </div>
                <div class="col-xl-9 col-lg-8">
                    <div class="row g-3">
                        <div class="gallery">
                            <img src="{{ asset('uploads/gallery/oh.jpg') }}" alt="OHPL" class="gallery-image gallery-slider-item">
                            <img src="{{ asset('uploads/gallery/oh2.jpg') }}" alt="OHPL" class="gallery-image gallery-slider-item">
                            <img src="{{ asset('uploads/gallery/oh3.jpg') }}" alt="OHPL" class="gallery-image gallery-slider-item">
                            <img src="{{ asset('uploads/gallery/oh4.jpg') }}" alt="OHPL" class="gallery-image gallery-slider-item">
                        </div>
                    </div>
                </div>
            </div>
            <hr class="category-divider">
        </div>

        <!-- CATHODIC -->
        <div class="gallery-section category-block" data-category="cathodic">
            <div class="row g-4 align-items-start">
                <div class="col-xl-3 col-lg-4">
                    <div class="category-info">
                        <div class="icon-circle">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <h3>Cathodic Protection (CP)</h3>
                        <p>Advanced corrosion protection for pipelines and structures.</p>
                    </div>
                </div>
                <div class="col-xl-9 col-lg-8">
                    <div class="row g-3">
                        <div class="gallery">
                            <img src="{{ asset('uploads/gallery/CP.jpg') }}" alt="Cathodic Protection" class="gallery-image gallery-slider-item">
                            <img src="{{ asset('uploads/gallery/cp2.jpg') }}" alt="Cathodic Protection" class="gallery-image gallery-slider-item">
                            <img src="{{ asset('uploads/gallery/cp4.jpg') }}" alt="Cathodic Protection" class="gallery-image gallery-slider-item">
                            <img src="{{ asset('uploads/gallery/cp3.jpg') }}" alt="Cathodic Protection" class="gallery-image gallery-slider-item">
                        </div>
                    </div>
                </div>
            </div>
            <hr class="category-divider">
        </div>

        <!-- FIBER -->
        <div class="gallery-section category-block" data-category="fiber">
            <div class="row g-4 align-items-start">
                <div class="col-xl-3 col-lg-4">
                    <div class="category-info">
                        <div class="icon-circle">
                            <i class="fa-solid fa-wave-square"></i>
                        </div>
                        <h3>Fiber Optic Communications (FOC)</h3>
                        <p>High-speed connectivity solutions for modern infrastructure.</p>
                    </div>
                </div>
                <div class="col-xl-9 col-lg-8">
                    <div class="row g-3">
                        <div class="gallery">
                            <img src="{{ asset('uploads/gallery/fo.jpg') }}" alt="Fiber Optics" class="gallery-image gallery-slider-item">
                            <img src="{{ asset('uploads/gallery/fo2.jpeg') }}" alt="Fiber Optics" class="gallery-image gallery-slider-item">
                            <img src="{{ asset('uploads/gallery/fo3.jpg') }}" alt="Fiber Optics" class="gallery-image gallery-slider-item">
                            <img src="{{ asset('uploads/gallery/fo4.jpg') }}" alt="Fiber Optics" class="gallery-image gallery-slider-item">
                        </div>
                    </div>
                </div>
            </div>
            <hr class="category-divider">
        </div>

        <!-- ELECTRICAL & INSTRUMENTAL -->
        <div class="gallery-section category-block" data-category="ei">
            <div class="row g-4 align-items-start">
                <div class="col-xl-3 col-lg-4">
                    <div class="category-info">
                        <div class="icon-circle">
                            <i class="fa-solid fa-gauge-high"></i>
                        </div>
                        <h3>Electrical &amp; Instrumental works (E&amp;I)</h3>
                        <p>Precision instrumentation and electrical contracting.</p>
                    </div>
                </div>
                <div class="col-xl-9 col-lg-8">
                    <div class="row g-3">
                        <div class="gallery">
                            <img src="{{ asset('uploads/gallery/ei.jpg') }}" alt="Electrical & Instrumental" class="gallery-image gallery-slider-item">
                            <img src="{{ asset('uploads/gallery/ei2.jpg') }}" alt="Electrical & Instrumental" class="gallery-image gallery-slider-item">
                            <img src="{{ asset('uploads/gallery/ei3.png') }}" alt="Electrical & Instrumental" class="gallery-image gallery-slider-item">
                            <img src="{{ asset('uploads/gallery/ei4.jpg') }}" alt="Electrical & Instrumental" class="gallery-image gallery-slider-item">
                        </div>
                    </div>
                </div>
            </div>
            <hr class="category-divider">
        </div>

        <!-- CIVIL WORKS -->
        <div class="gallery-section category-block" data-category="civil">
            <div class="row g-4 align-items-start">
                <div class="col-xl-3 col-lg-4">
                    <div class="category-info">
                        <div class="icon-circle">
                            <i class="fa-solid fa-person-digging"></i>
                        </div>
                        <h3>Civil Works</h3>
                        <p>High-quality civil engineering and earthwork construction.</p>
                    </div>
                </div>
                <div class="col-xl-9 col-lg-8">
                    <div class="row g-3">
                        <div class="gallery">
                            <img src="{{ asset('uploads/gallery/c1.png') }}" alt="Civil Works" class="gallery-image gallery-slider-item">
                            <img src="{{ asset('uploads/gallery/c2.png') }}" alt="Civil Works" class="gallery-image gallery-slider-item">
                            <img src="{{ asset('uploads/gallery/c3.png') }}" alt="Civil Works" class="gallery-image gallery-slider-item">
                            <img src="{{ asset('uploads/gallery/c4.png') }}" alt="Civil Works" class="gallery-image gallery-slider-item">
                        </div>
                    </div>
                </div>
            </div>
            <hr class="category-divider">
        </div>

        @if(isset($projects) && $projects->count() > 0)
            @foreach($projects as $p)
                @php
                    $pGallery = is_array($p->gallery) ? $p->gallery : json_decode($p->gallery ?? '[]', true);
                @endphp
                @if(!empty($pGallery))
                <div class="gallery-section category-block" data-category="project-{{ $p->id }}">
                    <div class="row g-4 align-items-start">
                        <div class="col-xl-3 col-lg-4">
                            <div class="category-info">
                                <div class="icon-circle">
                                    <i class="fa-solid fa-building"></i>
                                </div>
                                <h3>{{ $p->project_name }}</h3>
                                <p>{{ Str::limit($p->short_description, 100) }}</p>
                                <a href="{{ route('project.detail', $p->slug) }}" class="read-more">View Project <i class="fa fa-arrow-right"></i></a>
                            </div>
                        </div>
                        <div class="col-xl-9 col-lg-8">
                            <div class="row g-3">
                                <div class="gallery">
                                    @foreach($pGallery as $gImg)
                                    <img src="{{ media_url($gImg) }}" alt="{{ $p->project_name }}" class="gallery-image gallery-slider-item">
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr class="category-divider">
                </div>
                @endif
            @endforeach
        @endif

    </div>
</section>

<!-- LIGHTBOX MODAL -->
<div class="custom-modal" id="galleryModal">
    <span class="close-btn" id="closeModal">&times;</span>
    <button class="nav-btn prev-btn" id="prevBtn">&#10094;</button>
    <img src="" class="modal-image" id="modalImage" alt="Enlarged View">
    <button class="nav-btn next-btn" id="nextBtn">&#10095;</button>
</div>

<style>
    .gallery {
        width: 100%;
        margin: 20px auto;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 15px;
    }

    .gallery img {
        width: 100%;
        height: 220px;
        object-fit: cover;
        border-radius: 10px;
        cursor: pointer;
        transition: 0.3s;
        display: block;
    }

    .gallery img:hover {
        transform: scale(1.03);
    }

    /* CUSTOM MODAL */
    .custom-modal {
        position: fixed;
        inset: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.92);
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
        max-height: 85vh;
        object-fit: contain;
        user-select: none;
        border-radius: 6px;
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
        width: 60px;
        height: 60px;
        border: none;
        background: rgba(255, 255, 255, 0.15);
        color: #fff;
        font-size: 36px;
        cursor: pointer;
        z-index: 1000;
        transition: 0.3s;
        border-radius: 50%;
        backdrop-filter: blur(4px);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .nav-btn:hover {
        background: rgba(255, 255, 255, 0.35);
    }

    .prev-btn {
        left: 20px;
    }

    .next-btn {
        right: 20px;
    }

    @media(max-width:768px) {
        .nav-btn {
            width: 45px;
            height: 45px;
            font-size: 26px;
        }

        .close-btn {
            font-size: 35px;
            right: 20px;
        }
    }

    .project-gallery {
        background: #fff;
    }

    .subtitle {
        color: #fff;
        font-size: 14px;
        letter-spacing: 1px;
        background-color: #198754;
        padding: 5px 15px;
        border-radius: 25px;
        width: fit-content;
    }

    .category-info {
        padding-right: 20px;
    }

    .icon-circle {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        border: 1px solid #d7e7df;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: #198754;
        margin-bottom: 20px;
    }

    .category-info h3 {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .category-info p {
        color: #666;
        margin-bottom: 15px;
        line-height: 1.6;
    }

    .category-info .read-more {
        color: #198754;
        font-weight: 600;
        text-decoration: none;
    }

    .category-divider {
        opacity: .15;
        margin: 40px 0;
    }

    @media(max-width:991px) {
        .category-info {
            text-align: center;
            padding-right: 0;
            margin-bottom: 25px;
        }

        .icon-circle {
            margin: auto auto 20px;
        }
    }
</style>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const images = Array.from(document.querySelectorAll('.gallery img'));
        const modal = document.getElementById('galleryModal');
        const modalImage = document.getElementById('modalImage');
        const closeBtn = document.getElementById('closeModal');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        let currentIndex = 0;

        function showImage() {
            if (images[currentIndex]) {
                modalImage.src = images[currentIndex].src;
            }
        }

        images.forEach((img, index) => {
            img.addEventListener('click', () => {
                currentIndex = index;
                showImage();
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
        });

        nextBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            currentIndex++;
            if (currentIndex >= images.length) currentIndex = 0;
            showImage();
        });

        prevBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            currentIndex--;
            if (currentIndex < 0) currentIndex = images.length - 1;
            showImage();
        });

        function closeModal() {
            modal.classList.remove('active');
            document.body.style.overflow = '';
        }

        closeBtn.addEventListener('click', closeModal);

        document.addEventListener('keydown', (e) => {
            if (!modal.classList.contains('active')) return;
            if (e.key === 'Escape') closeModal();
            if (e.key === 'ArrowRight') nextBtn.click();
            if (e.key === 'ArrowLeft') prevBtn.click();
        });

        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
    });
</script>
@endpush
@endsection
