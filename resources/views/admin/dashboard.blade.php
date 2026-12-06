@extends('layouts.admin')

@section('title', 'لوحة القيادة')

@section('content')
<h2 class="h4 mb-4">لوحة القيادة</h2>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5 class="card-title">الأصناف</h5>
                <p class="display-6">{{ $categoriesCount }}</p>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-secondary">إدارة الأصناف</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5 class="card-title">المنتجات</h5>
                <p class="display-6">{{ $productsCount }}</p>
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-secondary">إدارة المنتجات</a>
            </div>
        </div>
    </div>
</div>
@endsection
