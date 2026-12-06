@extends('layouts.admin')

@section('title', 'إضافة منتج')

@section('content')
<h2 class="h4 mb-3">إضافة منتج جديد</h2>

<form action="{{ route('admin.products.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="name" class="form-label">اسم المنتج</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control" placeholder="اسم المنتج">
    </div>

    <div class="mb-3">
        <label for="quantity" class="form-label">الكمية</label>
        <input type="number" name="quantity" id="quantity" value="{{ old('quantity') }}" min="0" class="form-control">
    </div>

    <div class="mb-3">
        <label for="price" class="form-label">السعر</label>
        <input type="number" name="price" id="price" value="{{ old('price') }}" min="0" step="0.01" class="form-control">
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">وصف المنتج</label>
        <textarea name="description" id="description" rows="4" class="form-control">{{ old('description') }}</textarea>
    </div>

    <div class="mb-3">
        <label for="category_id" class="form-label">اختر الصنف</label>
        <select name="category_id" id="category_id" class="form-select">
            <option value="">-- اختر الصنف --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">حفظ</button>
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">رجوع</a>
</form>
@endsection
