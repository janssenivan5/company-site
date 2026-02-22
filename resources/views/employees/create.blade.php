@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="mb-3">Tambah Karyawan</h3>

        <form action="{{ route('employees.store') }}" method="POST">
            @include('employees._form')
            <div class="d-flex gap-2">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <a class="btn btn-secondary" href="{{ route('employees.index') }}">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection