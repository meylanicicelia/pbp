<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Hotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function index()
    {
        // Menampilkan data reservasi milik user yang sedang login (Session Auth)
        $reservations = Reservation::with('hotel')->where('user_id', Auth::id())->get();
        return view('reservations.index', compact('reservations'));
    }

    public function create()
    {
        $hotels = Hotel::all();
        return view('reservations.create', compact('hotels'));
    }

    public function store(Request $request)
    {
        // Validasi Input Form
        $request->validate([
            'hotel_id' => 'required|exists:hotels,id',
            'tanggal_booking' => 'required|date|after_or_equal:today',
            'jumlah_kamar' => 'required|numeric|min:1',
        ]);

        Reservation::create([
            'user_id' => Auth::id(), // Mengambil ID dari session login
            'hotel_id' => $request->hotel_id,
            'tanggal_booking' => $request->tanggal_booking,
            'jumlah_kamar' => $request->jumlah_kamar,
        ]);

        return redirect()->route('reservations.index')->with('success', 'Reservasi berhasil dibuat!');
    }

    public function edit(Reservation $reservation)
    {
        $hotels = Hotel::all();
        return view('reservations.edit', compact('reservation', 'hotels'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $request->validate([
            'hotel_id' => 'required|exists:hotels,id',
            'tanggal_booking' => 'required|date',
            'jumlah_kamar' => 'required|numeric|min:1',
        ]);

        $reservation->update($request->all());
        return redirect()->route('reservations.index')->with('success', 'Reservasi berhasil diperbarui!');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();
        return redirect()->route('reservations.index')->with('success', 'Reservasi berhasil dibatalkan!');
    }
}