@extends('layouts.main')

@section('title', 'Imah Wangi - Your Signature, Your Scent')

@section('content')
<!-- Banner Carousel -->
@if($banners->count() > 0)
<section class="banner-carousel mb-5">
    <div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            @foreach($banners as $index => $banner)
                <button type="button" data-bs-target="#bannerCarousel" data-bs-slide-to="{{ $index }}" class="{{ $index === 0 ? 'active' : '' }}" aria-current="{{ $index === 0 ? 'true' : 'false' }}" aria-label="Slide {{ $index + 1 }}"></button>
            @endforeach
        </div>
        <div class="carousel-inner">
            @foreach($banners as $index => $banner)
                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                    @if($banner->link)
                        <a href="{{ $banner->link }}">
                            <img src="{{ asset($banner->image) }}" class="d-block w-100" alt="{{ $banner->title }}" style="max-height: 500px; object-fit: cover;">
                        </a>
                    @else
                        <img src="{{ asset($banner->image) }}" class="d-block w-100" alt="{{ $banner->title }}" style="max-height: 500px; object-fit: cover;">
                    @endif
                    @if($banner->title || $banner->subtitle)
                        <div class="carousel-caption d-none d-md-block" style="background: rgba(0,0,0,0.5); padding: 20px; border-radius: 8px;">
                            @if($banner->title)
                                <h2 style="color: var(--color-gold); font-weight: 700;">{{ $banner->title }}</h2>
                            @endif
                            @if($banner->subtitle)
                                <p style="font-size: 1.1rem;">{{ $banner->subtitle }}</p>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
        @if($banners->count() > 1)
            <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        @endif
    </div>
</section>
@endif

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center fade-in-up">
                <h1>Imah Wangi</h1>
                <p class="lead">Your Signature, Your Scent</p>
                <p class="mb-4">Discover our exclusive collection or create your own luxury fragrance</p>
                <div class="mt-4">
                    <a href="{{ route('shop.index') }}" class="btn btn-gold me-3">Shop Now</a>
                    <a href="{{ route('custom.index') }}" class="btn btn-black">Create Custom Perfume</a>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Pilih Botol -->
<section class="py-5" style="background:#fff8ec">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Pilih Botol Dulu</h2>
            <p class="text-muted">Klik botolnya, langsung racik parfum custom kamu</p>
        </div>
        <div class="row g-4">
<div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('custom.index', ['botol' => 'ramping-10-10']) }}" class="text-decoration-none">
                    <div class="card h-100 text-center p-3">
                        <img src="{{ asset('images/botol/ramping-10.jpg') }}" alt="Botol Ramping 10 ml" style="height:220px;object-fit:contain">
                        <h5 class="mt-3 text-dark">Botol Ramping</h5>
                        <p class="text-muted mb-2">10 ml</p>
                        <span class="btn btn-gold">Pilih Botol Ini</span>
                    </div>
                </a>
            </div>
<div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('custom.index', ['botol' => 'hijau-15-15']) }}" class="text-decoration-none">
                    <div class="card h-100 text-center p-3">
                        <img src="{{ asset('images/botol/hijau-15.jpg') }}" alt="Botol Hijau 15 ml" style="height:220px;object-fit:contain">
                        <h5 class="mt-3 text-dark">Botol Hijau</h5>
                        <p class="text-muted mb-2">15 ml</p>
                        <span class="btn btn-gold">Pilih Botol Ini</span>
                    </div>
                </a>
            </div>
<div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('custom.index', ['botol' => 'adg-silver-30-20']) }}" class="text-decoration-none">
                    <div class="card h-100 text-center p-3">
                        <img src="{{ asset('images/botol/adg-silver-30.jpg') }}" alt="Botol ADG Silver 20 ml" style="height:220px;object-fit:contain">
                        <h5 class="mt-3 text-dark">Botol ADG Silver</h5>
                        <p class="text-muted mb-2">20 ml</p>
                        <span class="btn btn-gold">Pilih Botol Ini</span>
                    </div>
                </a>
            </div>
<div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('custom.index', ['botol' => 'bola-silver-30-30']) }}" class="text-decoration-none">
                    <div class="card h-100 text-center p-3">
                        <img src="{{ asset('images/botol/bola-silver-30.jpg') }}" alt="Botol Bola Silver 30 ml" style="height:220px;object-fit:contain">
                        <h5 class="mt-3 text-dark">Botol Bola Silver</h5>
                        <p class="text-muted mb-2">30 ml</p>
                        <span class="btn btn-gold">Pilih Botol Ini</span>
                    </div>
                </a>
            </div>
<div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('custom.index', ['botol' => 'frosted-hitam-30-30']) }}" class="text-decoration-none">
                    <div class="card h-100 text-center p-3">
                        <img src="{{ asset('images/botol/frosted-hitam-30.jpg') }}" alt="Botol Frosted Hitam 30 ml" style="height:220px;object-fit:contain">
                        <h5 class="mt-3 text-dark">Botol Frosted Hitam</h5>
                        <p class="text-muted mb-2">30 ml</p>
                        <span class="btn btn-gold">Pilih Botol Ini</span>
                    </div>
                </a>
            </div>
<div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('custom.index', ['botol' => 'chloe-putih-30-30']) }}" class="text-decoration-none">
                    <div class="card h-100 text-center p-3">
                        <img src="{{ asset('images/botol/chloe-putih-30.jpg') }}" alt="Botol Chloe Putih 30 ml" style="height:220px;object-fit:contain">
                        <h5 class="mt-3 text-dark">Botol Chloe Putih</h5>
                        <p class="text-muted mb-2">30 ml</p>
                        <span class="btn btn-gold">Pilih Botol Ini</span>
                    </div>
                </a>
            </div>
<div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('custom.index', ['botol' => 'casa-hitam-30-30']) }}" class="text-decoration-none">
                    <div class="card h-100 text-center p-3">
                        <img src="{{ asset('images/botol/casa-hitam-30.jpg') }}" alt="Botol Casa Hitam 30 ml" style="height:220px;object-fit:contain">
                        <h5 class="mt-3 text-dark">Botol Casa Hitam</h5>
                        <p class="text-muted mb-2">30 ml</p>
                        <span class="btn btn-gold">Pilih Botol Ini</span>
                    </div>
                </a>
            </div>
<div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('custom.index', ['botol' => 'adg-silver-30-30']) }}" class="text-decoration-none">
                    <div class="card h-100 text-center p-3">
                        <img src="{{ asset('images/botol/adg-silver-30.jpg') }}" alt="Botol ADG Silver 30 ml" style="height:220px;object-fit:contain">
                        <h5 class="mt-3 text-dark">Botol ADG Silver</h5>
                        <p class="text-muted mb-2">30 ml</p>
                        <span class="btn btn-gold">Pilih Botol Ini</span>
                    </div>
                </a>
            </div>
<div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('custom.index', ['botol' => 'hitam-elegan-35-35']) }}" class="text-decoration-none">
                    <div class="card h-100 text-center p-3">
                        <img src="{{ asset('images/botol/hitam-elegan-35.jpg') }}" alt="Botol Hitam Elegan 35 ml" style="height:220px;object-fit:contain">
                        <h5 class="mt-3 text-dark">Botol Hitam Elegan</h5>
                        <p class="text-muted mb-2">35 ml</p>
                        <span class="btn btn-gold">Pilih Botol Ini</span>
                    </div>
                </a>
            </div>
<div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('custom.index', ['botol' => 'chloe-putih-30-50']) }}" class="text-decoration-none">
                    <div class="card h-100 text-center p-3">
                        <img src="{{ asset('images/botol/chloe-putih-30.jpg') }}" alt="Botol Chloe Putih 50 ml" style="height:220px;object-fit:contain">
                        <h5 class="mt-3 text-dark">Botol Chloe Putih</h5>
                        <p class="text-muted mb-2">50 ml</p>
                        <span class="btn btn-gold">Pilih Botol Ini</span>
                    </div>
                </a>
            </div>
<div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('custom.index', ['botol' => 'bintik-segitiga-50-50']) }}" class="text-decoration-none">
                    <div class="card h-100 text-center p-3">
                        <img src="{{ asset('images/botol/bintik-segitiga-50.jpg') }}" alt="Botol Bintik Segitiga 50 ml" style="height:220px;object-fit:contain">
                        <h5 class="mt-3 text-dark">Botol Bintik Segitiga</h5>
                        <p class="text-muted mb-2">50 ml</p>
                        <span class="btn btn-gold">Pilih Botol Ini</span>
                    </div>
                </a>
            </div>
<div class="col-6 col-md-4 col-lg-3">
                <a href="{{ route('custom.index', ['botol' => 'catur-besar-100-100']) }}" class="text-decoration-none">
                    <div class="card h-100 text-center p-3">
                        <img src="{{ asset('images/botol/catur-besar-100.jpg') }}" alt="Botol Catur Besar 100 ml" style="height:220px;object-fit:contain">
                        <h5 class="mt-3 text-dark">Botol Catur Besar</h5>
                        <p class="text-muted mb-2">100 ml</p>
                        <span class="btn btn-gold">Pilih Botol Ini</span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Featured Collection</h2>
            <p class="text-muted">Explore our signature fragrances</p>
        </div>
        
        <div class="row g-4">
            @forelse($featuredProducts as $product)
                <div class="col-md-4">
                    <div class="card card-valoria">
                        @if($product->image)
                            <img src="{{ asset($product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 250px; object-fit: cover;">
                        @else
                            <div class="card-img-top d-flex align-items-center justify-content-center" style="height: 250px; background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%);">
                                <i class="fas fa-image fa-3x" style="color: var(--color-gold); opacity: 0.3;"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text">{{ Str::limit($product->description, 100) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                <a href="{{ route('shop.show', $product->id) }}" class="btn btn-sm btn-gold">View Details</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">No products available at the moment.</p>
                </div>
            @endforelse
        </div>
        
        @if($featuredProducts->count() > 0)
            <div class="text-center mt-5">
                <a href="{{ route('shop.index') }}" class="btn btn-black">View All Products</a>
            </div>
        @endif
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <div class="text-center mb-5">
            <h2>Why Choose Imah Wangi</h2>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4 text-center">
                <div class="mb-3">
                    <i class="fas fa-gem fa-3x" style="color: var(--color-gold);"></i>
                </div>
                <h4>Premium Quality</h4>
                <p class="text-muted">Only the finest ingredients for our exclusive fragrances</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="mb-3">
                    <i class="fas fa-palette fa-3x" style="color: var(--color-gold);"></i>
                </div>
                <h4>Custom Creation</h4>
                <p class="text-muted">Design your own unique scent with our custom perfume builder</p>
            </div>
            <div class="col-md-4 text-center">
                <div class="mb-3">
                    <i class="fas fa-shipping-fast fa-3x" style="color: var(--color-gold);"></i>
                </div>
                <h4>Fast Delivery</h4>
                <p class="text-muted">Quick and secure shipping to your doorstep</p>
            </div>
        </div>
    </div>
</section>
@endsection
