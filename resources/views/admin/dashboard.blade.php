@extends('layouts.admin')

@section('title', 'Tổng quan | Maison Mocha')

@section('styles')
    @if (data_get(request()->attributes->get('account'), 'TaiKhoan.Quyen.MaQ') === 'QT')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @endif
@endsection

@section('scripts')
    <script
        id="adminDashboardScript"
        type="module"
        src="{{ asset('admin/js/dashboard/dashboard.js') }}?v=2"
    ></script>
@endsection