@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">Data Karyawan</h3>
    <a class="btn btn-primary" href="{{ route('employees.create') }}">+ Tambah</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Umur</th>
                        <th>Alamat</th>
                        <th>No. Telp</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($employees as $i => $e)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $e->name }}</td>
                        <td>{{ $e->age }}</td>
                        <td>{{ $e->address }}</td>
                        <td>{{ $e->phone }}</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-warning" href="{{ route('employees.edit', $e) }}">Edit</a>

                            <form action="{{ route('employees.destroy', $e) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Belum ada data.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection