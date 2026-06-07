@extends('layouts.app')

@section('title','Tambah User')

@section('content')

<div class="container mt-5">

    <h1>Tambah User</h1>

    <form action="{{ route('user-management.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control">
        </div>

        <div class="mb-3">
            <label>NPM</label>
            <input type="text" name="npm" class="form-control">
        </div>

        <div class="mb-3">
            <label>Kelas</label>

            <select name="kelas_id" class="form-select">

                @foreach($kelas as $k)

                <option value="{{ $k->id }}">
                    {{ $k->nama_kelas }}
                </option>

                @endforeach

            </select>

        </div>

        <button type="submit" class="btn btn-primary">
            Tambah
        </button>

    </form>

</div>

@endsection