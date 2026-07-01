@extends('layouts.bootstrap-app')

@section('content')
<div class="card shadow-sm p-4 rounded bg-white">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Daftar Hotel Terdaftar</h2>
        <a href="{{ route('hotels.create') }}" class="btn btn-primary">+ Tambah Hotel Baru</a>
    </div>

    <!-- Form Pencarian Data -->
    <form action="{{ route('hotels.index') }}" method="GET" class="row g-2 mb-3">
        <div class="col-md-10">
            <input type="text" name="search" class="form-control" placeholder="Cari nama hotel atau lokasi..." value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-secondary w-100">Cari</button>
        </div>
    </form>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Nama Hotel</th>
                    <th>Lokasi</th>
                    <th>Harga per Malam</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hotels as $hotel)
                <tr>
                    <td>{{ $hotel->nama_hotel }}</td>
                    <td>{{ $hotel->lokasi }}</td>
                    <td>Rp {{ number_format($hotel->harga, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('hotels.edit', $hotel->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('hotels.destroy', $hotel->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection