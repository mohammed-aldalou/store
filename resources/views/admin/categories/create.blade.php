@extends('layouts.admin')

@section('title', 'إضافة صنف')

@section('content')
<h2 class="h4 mb-3">إضافة صنف جديد</h2>

<form action="{{ route('admin.categories.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="name" class="form-label">اسم الصنف</label>
        <input type="text" name="name" id="name" value="{{ old('name') }}" class="form-control" placeholder="اسم الصنف">
    </div>
    <button type="submit" class="btn btn-primary">حفظ</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">رجوع</a>
</form>
@endsection
