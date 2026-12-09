<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quản trị | Maison Mocha')</title>
    <link rel="stylesheet" href="{{ asset('admin/css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/account-menu.css') }}">
    @yield('styles')
</head>
<body data-account-role="{{ data_get(request()->attributes->get('account'), 'TaiKhoan.Quyen.MaQ', '') }}">
</html>
<body data-account-role="{{ data_get(request()->attributes->get('account'), 'TaiKhoan.Quyen.MaQ', '') }}">
    <script src="{{ asset('js/account-menu.js') }}"></script>
    @yield('content')
    @yield('scripts')
</body>