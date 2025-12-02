<?php

namespace App\Http\Controllers;

use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WilayahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Wilayah::all();
        return view('backend.wilayah.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.wilayah.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'nullable|string|max:50',
        ]);

        $wilayah = Wilayah::create([
            'nama' => $validated['nama'],
            'kode' => $validated['kode'] ?? null,
        ]);

        return redirect()->route('wilayah.index')->with('success', 'Wilayah created.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $wilayah = Wilayah::findOrFail($id);
        return view('backend.wilayah.show', compact('wilayah'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $wilayah = Wilayah::findOrFail($id);
        return view('backend.wilayah.edit', compact('wilayah'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $wilayah = Wilayah::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'kode' => 'nullable|string|max:50',
        ]);

        $wilayah->nama = $validated['nama'];
        $wilayah->kode = $validated['kode'] ?? null;
        $wilayah->save();

        return redirect()->route('wilayah.index')->with('success', 'Wilayah updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $wilayah = Wilayah::findOrFail($id);
        $wilayah->delete();
        return redirect()->route('wilayah.index')->with('success', 'Wilayah deleted.');
    }
}
