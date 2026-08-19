<?php

namespace App\Http\Controllers;

use App\Models\leaflet;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class LeafletController extends Controller
{
    public function leaflet(Request $request)
    {
        $search = $request->input('search');
        $data = leaflet::where('leaflet', 'like', "%$search%")->get();
        return view('data-leaflet', [
            'title' => 'Data Leaflet',
            'leaflet' => $data
        ]);
    }

    public function create()
    {
        return view('create-leaflet', [
            'title' => 'Create',
        ]);
    }

    public function tambah(Request $request)
    {
        $this->validate($request, [
            'gambar'     => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'leaflet'     => 'required',
            'jumlah'   => 'required'
        ]);

        if ($request->has('gambar')) {
            
            $file = $request->file('gambar');
            $extension = $file->getClientOriginalExtension();
            
            $filename = time().'.'.$extension;

            $path = 'public/poster/';
            $file->move($path, $filename);
        }

        leaflet::create([
            'gambar'     => $path.$filename,
            'leaflet'     => $request->leaflet,
            'jumlah'   => $request->jumlah
        ]);

        return redirect()->route('DataLeaflet');
    }

    public function edit(string $id)
    {
        $editleaflet = leaflet::find($id);
        return view('edit-leaflet', [
            'title' => 'Edit',
            'editleaflet' => $editleaflet
        ]);
    }

    public function ubah(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'gambar'     => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'leaflet'     => 'required',
            'jumlah'   => 'required' 
        ]);

        if ($request->has('gambar')) {
            
            $file = $request->file('gambar');
            $extension = $file->getClientOriginalExtension();
            
            $filename = time().'.'.$extension;
            
            $path = 'public/poster/';
            $file->move($path, $filename);
        }

        leaflet::find($id)->update([
            'gambar'     => $path.$filename,
            'leaflet'     => $request->leaflet,
            'jumlah'   => $request->jumlah
        ]);

        return redirect()->route('DataLeaflet');
    }

    public function hapus(string $id)
    {
        $hapusleaflet = leaflet::find($id);
        $hapusleaflet->delete();

        return redirect()->route('DataLeaflet');
    }
}
