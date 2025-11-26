@extends('layouts.admin')

@section('title', 'Daftar Kategori')

@section('content')

<style>
    .kategori-wrapper {
        background: #fff5f5;
        padding: 25px;
        border-radius: 15px;
    }
    .kategori-card {
        background: #ffffff;
        border-radius: 15px;
        padding: 20px;
        border: none;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .table th {
        background: #ffe3e3;
        font-weight: bold;
    }

    .btn-danger {
        background-color: #dc3545 !important;
        border: none;
    }

    .btn-warning {
        background-color: #ffca2c !important;
        border: none;
    }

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
        <a href="{{ route('admin.kategori.create') }}" class="btn btn-danger mb-3">
            + Tambah Kategori
        </a>

        {{-- TABLE --}}
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @foreach($kategoris as $index => $kategori)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $kategori->nama_kategori }}</td>
                    <td>
                        <a 
                            href="{{ route('admin.kategori.edit', $kategori->id_kategori) }}" 
                            class="btn btn-warning btn-sm"
                        >
                            Edit
                        </a>

                        <form 
                            action="{{ route('admin.kategori.destroy', $kategori->id_kategori) }}" 
                            method="POST" 
                            class="d-inline"
                            onsubmit="return confirm('Hapus kategori ini?')"
                        >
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
