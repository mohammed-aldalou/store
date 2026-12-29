@extends('layouts.admin')

@section('title', 'الأصناف')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="h4 mb-0">الأصناف</h2>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-secondary">أضف صنف جديد</a>
</div>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>اسم الصنف</th>
                <th>عدد المنتجات</th>
                <th>الأحداث</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->products_count }}</td>
                    <td>
                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-info">تعديل</a>
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('حذف الصنف سيحذف منتجاته أيضًا. هل أنت متأكد؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">لا توجد أصناف بعد</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="d-flex justify-content-center">
    {{ $categories->links('pagination::bootstrap-5') }}
</div>
@endsection
