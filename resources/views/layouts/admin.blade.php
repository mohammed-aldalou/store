<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة التحكم') - المتجر</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <style>
        .sidebar { min-height: calc(100vh - 56px); }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark bg-dark sticky-top p-0 shadow">
        <a class="navbar-brand px-3" href="{{ route('admin.dashboard') }}">اسم الشركة</a>
        <div class="d-flex align-items-center px-3 text-white">
            <a href="{{ route('store.index') }}" class="btn btn-sm btn-outline-light ms-2">عرض المتجر</a>
            <span class="ms-3">{{ auth()->user()->name }}</span>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light">تسجيل الخروج</button>
            </form>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-3 col-lg-2 bg-light sidebar border-start pt-3">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active fw-bold' : '' }}"
                           href="{{ route('admin.dashboard') }}">لوحة القيادة</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active fw-bold' : '' }}"
                           href="{{ route('admin.categories.index') }}">الأصناف</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active fw-bold' : '' }}"
                           href="{{ route('admin.products.index') }}">المنتجات</a>
                    </li>
                    <li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
       href="{{ route('admin.orders.index') }}">الطلبات</a>
</li>
                </ul>
            </nav>

            <main class="col-md-9 col-lg-10 px-md-4 py-4">
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
