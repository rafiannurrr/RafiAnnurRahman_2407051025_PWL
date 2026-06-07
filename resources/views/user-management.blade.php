@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <h1>User Management</h1>

    <a href="{{ route('user-management.create') }}" class="btn btn-primary mb-3">
        Tambah User
    </a>

    <table class="table table-bordered">

        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>NPM</th>
                <th>Kelas</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        @foreach($users as $user)

        <tr>

            <td>{{ $user->id }}</td>
            <td>{{ $user->nama }}</td>
            <td>{{ $user->npm }}</td>
            <td>{{ $user->nama_kelas }}</td>

            <td>

                <button
                    class="btn btn-warning"
                    data-bs-toggle="modal"
                    data-bs-target="#editModal{{ $user->id }}">
                    Edit
                </button>

                <form
                    action="{{ route('user-management.destroy',$user->id) }}"
                    method="POST"
                    style="display:inline-block">

                    @csrf
                    @method('DELETE')

                    <button
                        class="btn btn-danger"
                        onclick="return confirm('Yakin hapus data?')">
                        Hapus
                    </button>

                </form>

            </td>

        </tr>

        @endforeach

        </tbody>

    </table>

</div>

@foreach($users as $user)

<div class="modal fade"
     id="editModal{{ $user->id }}"
     tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <form
                action="{{ route('user-management.update',$user->id) }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="modal-header">

                    <h5 class="modal-title">
                        Edit User
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                    </button>

                </div>

                <div class="modal-body">

                    <div class="mb-3">

                        <label>Nama</label>

                        <input
                            type="text"
                            name="nama"
                            class="form-control"
                            value="{{ $user->nama }}">

                    </div>

                    <div class="mb-3">

                        <label>NPM</label>

                        <input
                            type="text"
                            name="npm"
                            class="form-control"
                            value="{{ $user->npm }}">

                    </div>

                    <div class="mb-3">

                        <label>Kelas</label>

                        <select
                            name="kelas_id"
                            class="form-select">

                            @foreach($kelas as $k)

                            <option
                                value="{{ $k->id }}"
                                {{ $k->id == $user->kelas_id ? 'selected' : '' }}>

                                {{ $k->nama_kelas }}

                            </option>

                            @endforeach

                        </select>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                        Close

                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary">

                        Simpan

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endforeach

@endsection