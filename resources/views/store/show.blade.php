@extends('layouts.store')

@section('title', $product->name)

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body text-center">
            <div class="rounded-circle bg-secondary mx-auto mb-3" style="width:160px;height:160px;"></div>
            <h2>{{ $product->name }}</h2>
            <span class="badge bg-info text-dark mb-3">{{ $product->category->name ?? '' }}</span>
            <p>{{ $product->description }}</p>
            <p class="fs-4 fw-bold">السعر: {{ $product->price }}</p>
            <p>الكمية المتوفرة: {{ $product->quantity }}</p>
            <a href="{{ route('store.index') }}" class="btn btn-outline-secondary">رجوع للمتجر</a>
        </div>
    </div>
        <div class="card shadow-sm mt-4 mb-5">
        <div class="card-body">
            <h4 class="mb-3">اطلب الآن</h4>

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('orders.store') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="text" name="customer_name" class="form-control mb-2" placeholder="الاسم" value="{{ old('customer_name') }}" required>
                <input type="text" name="phone" class="form-control mb-2" placeholder="رقم الجوال" value="{{ old('phone') }}" required>
                <input type="text" name="address" class="form-control mb-2" placeholder="العنوان" value="{{ old('address') }}" required>
                <input type="number" name="quantity" class="form-control mb-3" value="{{ old('quantity', 1) }}" min="1" required>
                <button type="submit" class="btn btn-primary w-100">إرسال الطلب</button>
            </form>
        </div>
    </div>
</div>
@endsection
