@extends('layouts.admin')
@section('title', 'Produk Saya')

@section('content')

<style>
    /* Paksa overwrite semua warna dengan !important */
    .produk-wrapper {
        background: #fff1f3 !important;
        padding: 25px !important;
        border-radius: 18px !important;
        width: 100% !important;
    }

    .produk-card {
        background: #ffffff !important;
        border-radius: 18px !important;
        border: none !important;
        padding: 25px !important;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08) !important;
    }

    .produk-table thead th {
        background: #ffc7d0 !important;
        color: #6b1f2a !important;
        text-align: center !important;
        font-weight: bold !important;
    }

    .btn-soft-danger {
        background-color: #ff4d6a !important;
        color: #fff !important;
        border-radius: 8px !important;
        border: none !important;
    }

    .btn-soft-warning {
        background-color: #ffcf70 !important;
        color: #5f3d00 !important;
        border-radius: 8px !important;
        border: none !important;
    }

    .table-bordered > :not(caption) > * > * {
        border-color: #f2c8d1 !important;
    }
</style>

<div class="produk-wrapper">

    <div class="produk-card">

        <h3 class="fw-bold mb-4" style="color:#9a2c3e !important;">Produk Saya</h3>

        <a href="{{ route('admin.produk.create') }}"
           class="btn btn-soft-danger mb-3 px-3 py-2">
            + Tambah Produk
        </a>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle produk-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($produks as $p)
                    <tr class="text-center">

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            @if ($p->image)
                                <img src="{{ asset('storage/'. $p->image) }}"
                                     style="width:60px; height:60px; object-fit:cover; border-radius:8px !important;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <td class="text-start fw-semibold" style="color:#7a2f3d !important;">
                            {{ $p->nama_produk }}
                        </td>

                        <td style="color:#7a2f3d !important;">
                            Rp {{ number_format($p->harga, 0, ',', '.') }}
                        </td>

                        <td style="color:#7a2f3d !important;">{{ $p->stok }}</td>

                        <td>
                            <a href="{{ route('admin.produk.edit', $p->id) }}"
                               class="btn btn-soft-warning btn-sm px-3">
                                Edit
                            </a>

                            <form action="{{ route('admin.produk.destroy', $p->id) }}"
                                  method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-soft-danger btn-sm px-3"
                                        onclick="return confirm('Yakin ingin menghapus?')">
                                    Hapus
                                </button>
                            </form>
                        </td>

                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>

    </div>

</div>

@endsection
