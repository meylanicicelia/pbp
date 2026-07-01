<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    public function index(Request $request)
    {
        // Fitur Pencarian / Filter Data
        $search = $request->get('search');
        $hotels = Hotel::when($search, function ($query, $search) {
            return $query->where('nama_hotel', 'LIKE', '%' . $search . '%')
                         ->orWhere('lokasi', 'LIKE', '%' . $search . '%');
        })->get();

        return view('hotels.index', compact('hotels'));
    }

    public function create()
    {
        return view('hotels.create');
    }

    public function store(Request $request)
    {
        // Validasi Input Form
        $request->validate([
            'nama_hotel' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
        ]);

        Hotel::create($request->all());
        return redirect()->route('hotels.index')->with('success', 'Hotel berhasil ditambahkan!');
    }

    public function edit(Hotel $hotel)
    {
        return view('hotels.edit', compact('hotel'));
    }

    public function update(Request $request, Hotel $hotel)
    {
        // Validasi Input Form
        $request->validate([
            'nama_hotel' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
        ]);

        $hotel->update($request->all());
        return redirect()->route('hotels.index')->with('success', 'Data hotel berhasil diubah!');
    }

    public function destroy(Hotel $hotel)
    {
        $hotel->delete();
        return redirect()->route('hotels.index')->with('success', 'Hotel berhasil dihapus!');
    }
}