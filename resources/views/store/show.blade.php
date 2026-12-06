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
</div>
@endsection
