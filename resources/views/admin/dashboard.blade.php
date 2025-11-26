@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')

<style>
    /* JUDUL */
    h2 {
        color: #ff6b81;
        font-weight: 700;
    }

    /* ALERT PENDING APPROVE */
    .alert-custom {
        background: #ffe8ec !important;
        border-left: 5px solid #ff6b81;
        color: #b8324d;
    }

    .btn-approve {
        background: #ff6b81 !important;
        border: none !important;
        color: white !important;
    }
    .btn-approve:hover {
        background: #ff4d67 !important;
    }

    /* CARD SUMMARY */
    .summary-card {
        background: #ffffff;
        border-radius: 18px;
        padding: 25px;
        text-align: center;
        border: none;
        box-shadow: 0 6px 14px rgba(255, 107, 129, 0.18);
        transition: 0.2s;
    }
    .summary-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 20px rgba(255, 107, 129, 0.25);
    }

    .summary-number {
        font-size: 42px;
        font-weight: 700;
        color: #ff6b81;
        margin-bottom: 5px;
    }

    .summary-label {
        color: #6c757d;
        font-size: 15px;
        font-weight: 500;
    }

</style>

<div class="mb-4">
    <h2>Dashboard Admin Marketplace Sekolah</h2>
</div>

{{-- NOTIFIKASI USER BELUM DI-APPROVE --}}
@if($pendingUsers > 0)
<div class="alert alert-custom shadow-sm rounded-4 p-3 d-flex justify-content-between align-items-center">
    <div class="fw-semibold">
        🔔 Ada <strong>{{ $pendingUsers }}</strong> member baru yang menunggu persetujuan.
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-approve btn-sm rounded-3 px-3">
        Lihat Pengguna
    </a>
</div>
@endif

<!-- SUMMARY SECTION -->
<div class="row">

    <!-- Total Pengguna -->
    <div class="col-md-3 mb-4">
        <div class="summary-card">
            <div class="summary-number">{{ $totalUser }}</div>
            <div class="summary-label">Total Pengguna</div>
        </div>
    </div>

    <!-- Total Toko -->
    <div class="col-md-3 mb-4">
        <div class="summary-card">
            <div class="summary-number">{{ $totalToko }}</div>
            <div class="summary-label">Total Toko</div>
        </div>
    </div>

    <!-- Total Produk -->
    <div class="col-md-3 mb-4">
        <div class="summary-card">
            <div class="summary-number">{{ $totalProduk }}</div>
            <div class="summary-label">Total Produk</div>
        </div>
    </div>

    <!-- Total Kategori -->
    <div class="col-md-3 mb-4">
        <div class="summary-card">
            <div class="summary-number">{{ $totalKategori }}</div>
            <div class="summary-label">Total Kategori</div>
        </div>
    </div>

</div>

@endsection
