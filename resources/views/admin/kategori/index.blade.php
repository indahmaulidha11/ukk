@extends('layouts.admin')

@section('title', 'Daftar Kategori')

@section('content')

<style>
    /* AREA WRAPPER */
    .kategori-wrapper {
        background: #fff6f6;
        padding: 25px;
        border-radius: 15px;
    }

    /* CARD UTAMA */
    .kategori-card {
        background: #ffffff;
        border-radius: 15px;
        padding: 20px;
        border: none;
        box-shadow: 0 4px 12px rgba(255, 107, 129, 0.18);
    }

    h3 {
        color: #ff6b81;
    }

    /* TABLE */
    .table th {
        background: #ff6b81 !important;
        color: white;
        border: none;
    }

    .table tbody tr:hover {
        background: #ffeef1;
    }

    /* BUTTON TAMBAH */
    .btn-add {
        background: #ff6b81 !important;
        border: none !important;
        color: white !important;
        padding: 10px 18px;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none !important;  /* FIX GARIS */
        display: inline-block;
        box-shadow: 0 3px 8px rgba(255, 107, 129, 0.35);
        transition: 0.25s ease-in-out;
    }

    .btn-add:hover {
        background: #ff4d67 !important;
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(255, 107, 129, 0.45);
    }

    /* BUTTON EDIT */
    .btn-warning {
        background-color: #ffc048 !important;
        border: none !important;
        color: #3d2e1f !important;
        font-weight: 600;
    }

    /* BUTTON HAPUS */
    .btn-danger {
        background-color: #ff4757 !important;
        border: none !important;
        font-weight: 600;
    }

    .btn-danger:hover {
        background-color: #e84141 !important;
    }

    /* BUTTON SIZE */
    .btn-sm {
        padding: 6px 12px;
        border-radius: 6px;
    }
</style>

<div class="kategori-wrapper">

    <h3 class="fw-bold mb-3">Daftar Kategori</h3>

    <div class="kategori-card">

        {{-- ALERT SUCCESS --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- BUTTON TAMBAH --}}
        <a href="{{ route('admin.kategori.create') }}" class="btn-add mb-3">
            + Tambah Kategori
        </a>

        {{-- TABLE --}}
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr class="text-center">
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($kategoris as $index => $kategori)
                <tr class="text-center">
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $kategori->nama_kategori }}</td>
                    <td>
                        <a 
                            href="{{ route('admin.kategori.edit', $kategori->id_kategori) }}" 
                            class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form 
                            action="{{ route('admin.kategori.destroy', $kategori->id_kategori) }}" 
                            method="POST" 
                            class="d-inline"
                            onsubmit="return confirm('Hapus kategori ini?')">
                            
                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm">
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

@endsection
