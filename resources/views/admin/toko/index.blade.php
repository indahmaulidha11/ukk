@extends('layouts.admin')

@section('title', 'Daftar Toko')

@section('content')

<style>
    .toko-wrapper {
        background: #fff1f3 !important;
        padding: 25px !important;
        border-radius: 18px !important;
        width: 100% !important;
    }

    .toko-card {
        background: #ffffff !important;
        border-radius: 18px !important;
        border: none !important;
        padding: 25px !important;
        box-shadow: 0 4px 16px rgba(0,0,0,0.08) !important;
    }

    .toko-table thead th {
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

<div class="toko-wrapper">

    <div class="toko-card">

        <h3 class="fw-bold mb-4" style="color:#9a2c3e !important;">Daftar Toko</h3>

        <a href="{{ route('admin.tokos.create') }}" 
           class="btn btn-soft-danger mb-3 px-3 py-2">
            + Tambah Toko
        </a>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle toko-table">
                <thead>
                    <tr class="text-center">
                        <th>No</th>
                        <th>Gambar</th>
                        <th>Nama Toko</th>
                        <th>Pemilik</th>
                        <th>Kontak</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @foreach($tokos as $t)
                    <tr class="text-center">

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            @if($t->gambar)
                                <img src="{{ asset('storage/'.$t->gambar) }}"
                                     style="width:60px; height:60px; object-fit:cover; border-radius:8px !important;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <td class="fw-semibold" style="color:#7a2f3d !important;">
                            {{ $t->nama_toko }}
                        </td>

                        <td style="color:#7a2f3d !important;">{{ $t->user->name }}</td>

                        <td style="color:#7a2f3d !important;">{{ $t->kontak_toko }}</td>

                        <td>
                            <a href="{{ route('admin.tokos.edit', $t->id) }}" 
                               class="btn btn-soft-warning btn-sm px-3">
                                Edit
                            </a>

                            <form action="{{ route('admin.tokos.destroy', $t->id) }}"
                                  method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-soft-danger btn-sm px-3"
                                        onclick="return confirm('Hapus toko?')">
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
