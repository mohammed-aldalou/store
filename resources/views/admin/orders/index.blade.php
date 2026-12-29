
@extends('layouts.admin')

@section('title', 'الطلبات')

@section('content')
<h2 class="h4 mb-3">الطلبات</h2>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>المنتج</th>
                <th>الزبون</th>
                <th>الجوال</th>
                <th>العنوان</th>
                <th>الكمية</th>
                <th>الحالة</th>
                <th>الأحداث</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->product->name ?? '-' }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->phone }}</td>
                    <td>{{ $order->address }}</td>
                    <td>{{ $order->quantity }}</td>
                    <td>
                        <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                <option value="pending" @selected($order->status === 'pending')>قيد الانتظار</option>
                                <option value="completed" @selected($order->status === 'completed')>مكتمل</option>
                                <option value="cancelled" @selected($order->status === 'cancelled')>ملغي</option>
                            </select>
                        </form>
                    </td>
                    <td>
                        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST"
                              onsubmit="return confirm('هل أنت متأكد من حذف الطلب؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">لا توجد طلبات بعد</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="d-flex justify-content-center">
    {{ $orders->links('pagination::bootstrap-5') }}
</div>
@endsection
