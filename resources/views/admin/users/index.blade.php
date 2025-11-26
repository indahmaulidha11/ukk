@extends('layouts.admin')

@section('title','Daftar Pengguna')

@section('content')

<div class="p-4" style="background:#fff6f6; border-radius:15px;">

    <div class="card border-0 shadow-sm" style="border-radius:15px;">
        <div class="card-body">

            <h3 class="fw-bold mb-4">Daftar Pengguna</h3>

            <a href="{{ route('admin.users.create') }}" class="btn btn-primary mb-3 px-3">
                + Tambah Pengguna
            </a>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr class="text-center">
                            <th>#</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th width="200px">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($users as $key => $user)
                        <tr class="text-center">
                            <td>{{ $key+1 }}</td>
                            <td class="text-start">{{ $user->name }}</td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->role }}</td>
                            <td>
                                @if($user->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @else
                                    <span class="badge bg-success">Approved</span>
                                @endif
                            </td>

                            <td>

                                {{-- TOMBOL APPROVE --}}
                                @if($user->status == 'pending')
                                <form action="{{ route('admin.users.approve', $user->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm btn-success px-3"
                                            onclick="return confirm('Setujui pengguna ini?')">
                                        Approve
                                    </button>
                                </form>
                                @endif

                                {{-- TOMBOL EDIT --}}
                                <a href="{{ route('admin.users.edit',$user->id) }}"
                                   class="btn btn-sm btn-warning px-3">
                                   Edit
                                </a>

                                {{-- TOMBOL HAPUS --}}
                                <form action="{{ route('admin.users.destroy',$user->id) }}"
                                      method="POST"
                                      class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('Yakin hapus?')"
                                            class="btn btn-sm btn-danger px-3">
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

</div>

@endsection
