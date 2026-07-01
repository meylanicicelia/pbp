@extends('layouts.bootstrap-app')

@section('content')
<div class="card shadow-sm p-4 mx-auto" style="max-width: 600px;">
    <h3>Form Reservasi Hotel Wisata</h3>
    <hr>

    <form action="{{ route('reservations.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Pilih Hotel</label>
            <select name="hotel_id" class="form-select" required>
                @foreach($hotels as $hotel)
                    <option value="{{ $hotel->id }}">{{ $hotel->nama_hotel }} - Rp {{ number_format($hotel->harga) }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Tanggal Check-In</label>
            <input type="date" name="tanggal_booking" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Jumlah Kamar</label>
            <input type="number" name="jumlah_kamar" class="form-control" min="1" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Konfirmasi Pemesanan</button>
    </form>
</div>
@endsection