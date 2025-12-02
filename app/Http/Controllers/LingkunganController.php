<?php

namespace App\Http\Controllers;

use App\Models\Lingkungan;
use App\Models\Wilayah;
use Illuminate\Http\Request;

class LingkunganController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Lingkungan::with('wilayah')->get();
        return view('backend.lingkungan.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $wilayahs = Wilayah::all();
        return view('backend.lingkungan.create', compact('wilayahs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'wilayah_id' => 'required|integer|exists:wilayah,id',
            'nama' => 'required|string|max:255',
            'kode' => 'nullable|string|max:50',
        ]);

        $lingkungan = Lingkungan::create([
            'wilayah_id' => $validated['wilayah_id'],
            'nama' => $validated['nama'],
            'kode' => $validated['kode'] ?? null,
        ]);

        return redirect()->route('lingkungan.index')->with('success', 'Lingkungan created.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $lingkungan = Lingkungan::with('wilayah')->findOrFail($id);
        return view('backend.lingkungan.show', compact('lingkungan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $lingkungan = Lingkungan::findOrFail($id);
        $wilayahs = Wilayah::all();
        return view('backend.lingkungan.edit', compact('lingkungan', 'wilayahs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $lingkungan = Lingkungan::findOrFail($id);

        $validated = $request->validate([
            'wilayah_id' => 'required|integer|exists:wilayah,id',
            'nama' => 'required|string|max:255',
            'kode' => 'nullable|string|max:50',
        ]);

        $lingkungan->wilayah_id = $validated['wilayah_id'];
        $lingkungan->nama = $validated['nama'];
        $lingkungan->kode = $validated['kode'] ?? null;
        $lingkungan->save();

        return redirect()->route('lingkungan.index')->with('success', 'Lingkungan updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $lingkungan = Lingkungan::findOrFail($id);
        $lingkungan->delete();
        return redirect()->route('lingkungan.index')->with('success', 'Lingkungan deleted.');
    }
}
