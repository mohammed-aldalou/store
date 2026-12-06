@extends('layouts.store')

@section('title', 'المتجر')

@section('content')
<div id="storeCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#storeCarousel" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#storeCarousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#storeCarousel" data-bs-slide-to="2"></button>
    </div>
    <div class="carousel-inner">
        <div class="carousel-item active bg-secondary text-white text-center py-5">
            <div class="container py-4">
                <h2>مرحبًا بكم في متجرنا</h2>
                <p>أحذية وملابس واكسسوارات وساعات بأسعار مناسبة.</p>
            </div>
        </div>
        <div class="carousel-item bg-dark text-white text-center py-5">
            <div class="container py-4">
                <h2>عروض مميزة</h2>
                <p>تصفّح المنتجات واختر ما يناسبك.</p>
            </div>
        </div>
        <div class="carousel-item bg-primary text-white text-center py-5">
            <div class="container py-4">
                <h2>تسوّق بسهولة</h2>
                <p>ابحث عن المنتج الذي تريده من شريط البحث بالأعلى.</p>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#storeCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#storeCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<div class="container mt-5">
    @if ($q !== '')
        <p class="text-muted">نتائج البحث عن: <strong>{{ $q }}</strong></p>
    @endif

    <div class="row row-cols-1 row-cols-md-3 g-4">
        @forelse ($products as $product)
            <div class="col">
                <div class="card h-100 text-center shadow-sm">
                    <div class="card-body">
                        <div class="rounded-circle bg-secondary mx-auto mb-3" style="width:120px;height:120px;"></div>
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <span class="badge bg-info text-dark mb-2">{{ $product->category->name ?? '' }}</span>
                        <p class="card-text text-muted">{{ \Illuminate\Support\Str::limit($product->description, 80) }}</p>
                        <p class="fw-bold">{{ $product->price }}</p>
                        <a href="{{ route('store.show', $product->id) }}" class="btn btn-secondary btn-sm">عرض التفاصيل</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning text-center">لا توجد منتجات مطابقة.</div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
