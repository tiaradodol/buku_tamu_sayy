<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    public function index()
    {
        $guests = Guest::latest()->get();
        return view('guest.index', compact('guests'));
    }

    public function store(Request $request)
    {
    Guest::create([
        'nama'  => $request->nama,
        'email' => $request->email,
        'pesan' => $request->pesan,
    ]);

    return back();
}
    public function edit($id)
    {
        $guest = Guest::findOrFail($id);
        return view('guest.edit', compact('guest'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'  => 'required',
            'email' => 'required|email',
            'pesan' => 'required'
        ]);

        $guest = Guest::findOrFail($id);
        $guest->update($request->all());

        return redirect('/')->with('success', '✏️ Pesan berhasil diupdate!');
    }

    public function destroy($id)
    {
        Guest::destroy($id);
        return redirect('/')->with('success', '🗑️ Pesan berhasil dihapus!');
    }
}