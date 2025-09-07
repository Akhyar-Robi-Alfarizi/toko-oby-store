<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cireng;

class CirengController extends Controller
{
    public function index()
    {
        $cireng = Cireng::all();
        return view('admin.cireng.cireng', compact('cireng'));
    }

    public function create()
    {
        return view('admin.cireng.tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'harga' => 'required|integer',
            'rasa'  => 'required',
        ]);

        $namaFile = time().'.'.$request->gambar->extension();
        $request->gambar->move(public_path('uploads'), $namaFile);

        Cireng::create([
            'gambar' => $namaFile,
            'harga' => $request->harga,
            'rasa'  => $request->rasa,
        ]);

        return redirect()->route('cireng.index')->with('success', 'Data cireng berhasil ditambahkan');
    }

    public function show($id)
    {
        $cireng = Cireng::findOrFail($id);
        return view('admin.cireng.show', compact('cireng'));
    }

    public function edit($id)
    {
        $cireng = Cireng::findOrFail($id);
        return view('admin.cireng.edit', compact('cireng'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'harga' => 'required|integer',
            'rasa'  => 'required',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $cireng = Cireng::findOrFail($id);

        if ($request->hasFile('gambar')) {
            $namaFile = time().'.'.$request->gambar->extension();
            $request->gambar->move(public_path('uploads'), $namaFile);
            $cireng->gambar = $namaFile;
        }

        $cireng->harga = $request->harga;
        $cireng->rasa  = $request->rasa;
        $cireng->save();

        return redirect()->route('cireng.index')->with('success', 'Data cireng berhasil diperbarui');
    }

    public function destroy($id)
    {
        $cireng = Cireng::findOrFail($id);
        
        // kalau ada file gambar, bisa sekalian dihapus
        if ($cireng->gambar && file_exists(public_path('uploads/' . $cireng->gambar))) {
            unlink(public_path('uploads/' . $cireng->gambar));
        }
    
        $cireng->delete();
    
        return redirect()->route('cireng.index')->with('success', 'Data berhasil dihapus!');
    }
    
}
