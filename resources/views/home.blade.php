@extends('layouts.app')
@section('title', 'Beranda')

@section('content')

<style>
/* =======================
        HERO FULL WIDTH
======================== */
.hero-full {
    width: 100%;
    position: relative;
    height: 380px;
    overflow: hidden;
}
.hero-full img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    filter: brightness(65%);
}
.hero-text-center {
    position: absolute;
    top: 50%;
    left: 8%;
    transform: translateY(-50%);
    color: white;
    max-width: 520px;
}
.hero-text-center h3 {
    font-size: 22px;
    color: #ffdf70;
    margin-bottom: 5px;
}
.hero-text-center h1 {
    font-size: 42px;
    font-weight: 800;
    line-height: 1.1;
    margin-bottom: 12px;
}
.hero-text-center p {
    font-size: 16px;
    max-width: 400px;
}

/* =======================
        PROMO FULL IMAGE
======================== */
.promo-row {
    width: 92%;
    max-width: 1200px;
    margin: 40px auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
}
.promo-box {
    position: relative;
    height: 180px;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 10px 22px rgba(0,0,0,0.16);
    display: flex;
    align-items: flex-end;
    padding: 22px;
}
.promo-box img.bg-img {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.promo-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(to bottom, rgba(0,0,0,0.05), rgba(0,0,0,0.55));
    z-index: 1;
}
.promo-text {
    position: relative;
    color: white;
    z-index: 3;
}
.promo-text h4 {
    font-size: 24px;
    font-weight: 800;
    margin-bottom: 4px;
}
.promo-text p {
    font-size: 16px;
    margin: 0;
}

/* =======================
        KATEGORI
======================== */
.category-wrapper {
    padding: 40px 70px;
}
.category-wrapper h2 {
    font-weight: 700;
    color: #d50000;
    margin-bottom: 20px;
}
.category-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 22px;
}
.category-box {
    background: #ececec;
    padding: 20px;
    height: 105px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 18px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.08);
}

/* =======================
        PRODUK TERBARU
======================== */
.trend-wrapper {
    padding: 30px 70px 60px;
}
.trend-wrapper h2 {
    font-weight: 700;
    color: #d50000;
    margin-bottom: 20px;
}
.trend-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
    gap: 25px;
}
.trend-card {
    background: white;
    border-radius: 15px;
    padding: 18px;
    text-align: center;
    box-shadow: 0 6px 20px rgba(0,0,0,0.12);
    transition: 0.25s;
}
.trend-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 26px rgba(0,0,0,0.18);
}
.trend-card img {
    width: 130px;
    height: 130px;
    border-radius: 12px;
    object-fit: cover;
}
.price {
    color: #d50000;
    font-weight: 700;
}

/* Tombol */
.btn-group-custom {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 8px;
}
.btn-detail,
.btn-beli {
    padding: 8px 14px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 700;
    text-decoration: none;
    color: white;
}
.btn-detail {
    background: #555;
}
.btn-detail:hover {
    background: #333;
}
.btn-beli {
    background: #d50000;
}
.btn-beli:hover {
    background: #a70000;
}
</style>


{{-- =======================
        HERO FULL WIDTH
======================== --}}
<section class="hero-full">
    <img src="{{ asset('assets/mie.jpeg') }}" alt="food">

    <div class="hero-text-center">
        <h3>Jajanan & Makanan Kekinian</h3>
        <h1>Mie Setan • Mie Jebew<br>Dimsum & Kentang Goreng</h1>
        <p>Nikmati berbagai menu pedas, gurih, manis dan aneka minuman seperti Es Teh, Pop Ice, hingga snack favoritmu!</p>
    </div>
</section>


{{-- =======================
        PROMO SECTION
======================== --}}
<div class="promo-row">

    <div class="promo-box">
        <img class="bg-img" src="{{ asset('assets/es.jpeg') }}">
        <div class="promo-overlay"></div>

        <div class="promo-text">
            <h4>Diskon 20%</h4>
            <p>Snack & Minuman</p>
        </div>
    </div>

    <div class="promo-box">
        <img class="bg-img" src="{{ asset('assets/snack.jpeg') }}">
        <div class="promo-overlay"></div>

        <div class="promo-text">
            <h4>Promo 15%</h4>
            <p>Mie & Dimsum</p>
        </div>
    </div>

</div>


{{-- =======================
        KATEGORI
======================== --}}
<section class="category-wrapper">
    <h2>Kategori</h2>

    <div class="category-grid">
        @foreach ($kategoris as $kategori)
            <div class="category-box">{{ $kategori->nama_kategori }}</div>
        @endforeach
    </div>
</section>


{{-- =======================
        PRODUK TERBARU
======================== --}}
<section class="trend-wrapper">
    <h2>Produk Terbaru</h2>

    <div class="trend-grid">
        @forelse ($produks as $p)
            <div class="trend-card">

                <img src="{{ asset('storage/' . $p->image) }}" alt="produk">

                <p class="mt-2 fw-bold">{{ $p->nama_produk }}</p>
                <p class="price mb-3">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>

                <div class="btn-group-custom">

                    {{-- Tombol Detail --}}
                    <a href="{{ route('produk.detail', $p->id) }}" class="btn-detail">
                        Detail
                    </a>

                    {{-- Tombol Beli via WhatsApp --}}
                    <a 
                        href="https://wa.me/6281234567890?text=Halo,%20saya%20ingin%20memesan%20{{ urlencode($p->nama_produk) }}"
                        target="_blank"
                        class="btn-beli">
                        Beli
                    </a>
                </div>

            </div>
        @empty
            <p class="text-muted">Belum ada produk tersedia.</p>
        @endforelse
    </div>
</section>

@endsection
