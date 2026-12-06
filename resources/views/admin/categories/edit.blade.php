@extends('layouts.admin')

@section('title', 'تعديل صنف')

@section('content')
<h2 class="h4 mb-3">تعديل الصنف</h2>

<form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="name" class="form-label">اسم الصنف</label>
        <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" class="form-control">
    </div>
    <button type="submit" class="btn btn-primary">تحديث</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">رجوع</a>
</form>
@endsection
