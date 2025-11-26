@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

<style>
body { background:#f7f9fc; font-family:"Poppins", sans-serif; margin:0; padding:0; }

/* ===== HERO ===== */
.hero-full { width:100%; height:550px; background:url('{{ asset("assets/foodmart1.jpg") }}') center/cover no-repeat; position:relative; display:flex; align-items:center; justify-content:center; color:#fff;}
.hero-overlay { position:absolute; top:0; left:0; right:0; bottom:0; background: rgba(0,0,0,0.45);}
.hero-content { position:relative; text-align:center;}
.hero-content h1 { font-size:56px; font-weight:800; margin-bottom:20px; color:#ff1744; text-shadow:3px 3px 12px rgba(0,0,0,0.5);}
.hero-content p { font-size:22px; margin-bottom:30px; text-shadow:2px 2px 8px rgba(0,0,0,0.5);}
.hero-content a { padding:14px 30px; font-size:16px; font-weight:600; border-radius:8px; text-decoration:none; margin:0 10px; transition:0.3s;}

/* MERAH */
.hero-content a.button { background:#d50000; color:white; }
.hero-content a.button:hover { background:#ff1744; }

.hero-content a.login-btn { background:#c62828; color:white; }
.hero-content a.login-btn:hover { background:#e53935; }

/* ===== CATEGORY ===== */
.category-wrapper { padding:60px 70px; }
.category-wrapper h2 { font-size:28px; color:#d50000; font-weight:700; margin-bottom:25px; }

.category-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:20px; }

.category-box {
    height:100px;
    border-radius:14px;
    display:flex;
    align-items:center;
    justify-content:flex-start;
    padding:15px;
    font-weight:700;
    font-size:18px;
    color:white;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
    transition:0.3s;
}
.category-box:hover { transform:translateY(-5px); box-shadow:0 10px 25px rgba(0,0,0,0.15); }

/* ===== PRODUK TERBARU ===== */
.trend-wrapper { padding:40px 70px; }
.trend-wrapper h2 { color:#d50000; margin-bottom:25px; }

.trend-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:22px; }

.trend-card {
    background:white;
    border-radius:14px;
    padding:15px;
    text-align:center;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
    transition:0.3s;
}
.trend-card:hover {
    transform:translateY(-6px);
    box-shadow:0 8px 25px rgba(0,0,0,0.15);
}

.trend-card img {
    width:130px;
    height:130px;
    object-fit:cover;
    border-radius:12px;
    margin-bottom:10px;
}

.trend-card p { margin:5px 0; }

/* MERAH Harga */
.price {
    font-size:16px;
    font-weight:700;
    color:#d50000;
    margin-bottom:10px;
}

/* Tombol Detail Produk merah */
.btn-detail {
    display:inline-block;
    padding:8px 20px;
    background:#d50000;
    color:white;
    border-radius:8px;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
    margin-top:10px;
}
.btn-detail:hover {
    background:#ff1744;
}

/* ===== FOOTER ===== */
footer { background:#b71c1c; color:white; padding:50px 70px; margin-top:60px;}
footer a { color:white; text-decoration:none; }
footer a:hover { text-decoration:underline;}

</style>

{{-- HERO --}}
<section class="hero-full">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Foodmart</h1>
        <p>Segar, Lezat, dan Terpercaya untuk Semua Kebutuhan Harianmu</p>
        <a href="{{ route('member.dashboard') }}" class="button">Belanja Sekarang</a>
        <a href="{{ route('login') }}" class="login-btn">Login Admin / Member</a>
    </div>
</section>

{{-- CATEGORY --}}
<section class="category-wrapper">
    <h2>Kategori</h2>
    <div class="category-grid">
        @php
            // WARNA ABU - GRADASI ELEGAN
            $colors = [
                '#e0e0e0', // abu muda
                '#cfcfcf',
                '#bdbdbd',
                '#9e9e9e',
                '#bdbdbd',
                '#cfcfcf',
                '#e0e0e0'
            ];
        @endphp

        @foreach($kategoris as $index => $kategori)
            @php
                $bgColor = $colors[$index % count($colors)];
            @endphp
            <div class="category-box" style="background: {{ $bgColor }}; color:#333;">
                {{ $kategori->nama_kategori }}
            </div>
        @endforeach
    </div>
</section>

{{-- PRODUK TERBARU --}}
<section class="trend-wrapper">
    <h2>Produk Terbaru</h2>
    <div class="trend-grid">
        @forelse ($produks as $p)
            <div class="trend-card">
                <a href="{{ route('produk.show', $p->id) }}">
                    <img src="{{ asset('storage/' . $p->image) }}" alt="{{ $p->nama_produk }}">
                </a>
                <p>{{ $p->nama_produk }}</p>
                <p class="price">Rp {{ number_format($p->harga,0,',','.') }}</p>
                <a href="{{ route('produk.show', $p->id) }}" class="btn-detail">Detail Produk</a>
            </div>
        @empty
            <p class="text-muted">Belum ada produk tersedia.</p>
        @endforelse
    </div>
</section>

@endsection
