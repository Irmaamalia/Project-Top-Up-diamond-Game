<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DiamondPackage;

class DiamondPackageController extends Controller
{
    public function index(){
        $diamonds = DiamondPackage::all();
        return view('admin.paket_diamond', compact('diamonds'));
    }
    public function tambah_paket_dm(){
        return view('admin.tambah_paket_dm');
    }
    public function proses_paket(Request $request){
        $request->validate([
            'jumlah_diamond' => 'required|integer|min:1',
            'harga' => 'required|integer|min:1',
        ]);
    
        
        DiamondPackage::create([
            'jumlah_diamond' => $request->jumlah_diamond,
            'harga' => $request->harga,
        ]);
    
        return redirect('/packet_diamond')->with('success', 'Paket diamond berhasil ditambahkan.');
    }
    public function edit_paket($id)
    {
    $diamonds = DiamondPackage::findOrFail($id);
    return view('admin.edit_dm', compact('diamonds'));
    }
    public function update_paket(Request $request, $id)
    {
    $request->validate([
        'jumlah_diamond' => 'required|integer|min:1',
        'harga' => 'required|integer|min:1',
    ]);

    $diamond = DiamondPackage::findOrFail($id);
    $diamond->update([
        'jumlah_diamond' => $request->jumlah_diamond,
        'harga' => $request->harga,
    ]);

    return redirect('/packet_diamond')->with('success', 'Paket diamond berhasil diperbarui.');
    }
    public function delete_paket($id)
{
    $diamond = DiamondPackage::findOrFail($id);
    $diamond->delete();

    return redirect('/packet_diamond')->with('success', 'Paket diamond berhasil dihapus.');
}


    
}
