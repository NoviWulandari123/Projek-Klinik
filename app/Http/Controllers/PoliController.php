<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PoliController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['poli'] = \App\Models\Poli::latest()->paginate(10);
        return view('poli_index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('poli_create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|min:3',
            'biaya' => 'required|numeric',
            'keterangan' => 'nullable|string'
        ]);
    
        \App\Models\Poli::create($validatedData);
    
        flash('Data Poli Berhasil Disimpan')->success(); // jika pakai laracasts/flash
        return redirect()->route('poli.index'); // lebih baik redirect ke index
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['poli'] = \App\Models\Poli::findOrFail($id);
        return view('poli_edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'nama' => 'required|min:3',
            'biaya' => 'required|numeric',
            'keterangan' => 'nullable|string'
        ]);
    
        $poli = \App\Models\Poli::findOrFail($id);
        $poli->update($validatedData);
    
        flash('Data Poli Berhasil Diperbarui')->success();
        return redirect()->route('poli.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Mencari data Poli berdasarkan ID
    $poli = \App\Models\Poli::findOrFail($id);

    // Hapus data poli
    $poli->delete();

    // Flash message sukses
    flash('Data Poli Berhasil Dihapus')->success();
    return back();
    }
}
