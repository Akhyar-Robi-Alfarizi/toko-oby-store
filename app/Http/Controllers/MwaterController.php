<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mwater;


class MwaterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $mwater = Mwater::all();
        return view('admin.mwater.mwater', compact('mwater'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.mwater.tambah');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'harga' => 'required|integer',
        ]);

        $namaFile = time() . '.' . $request->gambar->extension();
        $request->gambar->move(public_path('uploads'), $namaFile);

        Mwater::create([
            'gambar' => $namaFile,
            'harga' => $request->harga,
        ]);

        return redirect()->route('mwater.index')->with('success', 'Data Magic Water berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $mwater = Mwater::findOrFail($id);
        return view('admin.mwater.show', compact('mwater'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $mwater = Mwater::findOrFail($id);
        return view('admin.mwater.edit', compact('mwater'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
    $request->validate([
        'harga' => 'required|integer',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $mwater = Mwater::findOrFail($id);

    if ($request->hasFile('gambar')) {
        $namaFile = time().'.'.$request->gambar->extension();
        $request->gambar->move(public_path('uploads'), $namaFile);
        $mwater->gambar = $namaFile;
    }

    $mwater->harga = $request->harga;
    $mwater->save();

    return redirect()->route('mwater.index')->with('success', 'Data Magic Water berhasil diperbarui');
}
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $mwater = Mwater::findOrFail($id);

        // kalau ada file gambar, bisa sekalian dihapus
        if ($mwater->gambar && file_exists(public_path('uploads/' . $mwater->gambar))) {
            unlink(public_path('uploads/' . $mwater->gambar));
        }

        $mwater->delete();

        return redirect()->route('mwater.index')->with('success', 'Data berhasil dihapus!');
    }
}
