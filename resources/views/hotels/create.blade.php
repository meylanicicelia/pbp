@extends('layouts.bootstrap-app')

@section('content')
<div class="card shadow-sm p-4 mx-auto style-card" style="max-width: 600px;">
    <h3>Tambah Objek Hotel</h3>
    <hr>
    
    <!-- Tampilan Error Validasi -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() . $errors as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('hotels.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Nama Hotel</label>
            <input type="text" name="nama_hotel" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Lokasi</label>
            <input type="text" name="lokasi" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Harga per Malam</label>
            <input type="number" name="harga" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success w-100">Simpan Data</button>
    </form>
</div>
@endsection