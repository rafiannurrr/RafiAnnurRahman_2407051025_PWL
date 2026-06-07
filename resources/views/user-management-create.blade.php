@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <h1>Tambah User</h1>

    <form action="{{ route('user-management.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>NPM</label>
            <input type="text" name="npm" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Kelas</label>
            <select name="kelas_id" class="form-control">
                @foreach($kelas as $item)
                    <option value="{{ $item->id }}">
                        {{ $item->nama_kelas }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">
            Simpan
        </button>

    </form>

</div>

@endsection