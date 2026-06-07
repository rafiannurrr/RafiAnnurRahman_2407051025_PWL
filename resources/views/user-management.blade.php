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
            </tr>
        </thead>

        <tbody>
            @foreach ($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->nama }}</td>
                <td>{{ $user->npm }}</td>
                <td>{{ $user->nama_kelas }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection