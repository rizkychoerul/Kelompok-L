<?php

namespace App\Http\Controllers;

use App\Models\datacart;
use App\Models\leaflet;
use App\Models\poster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Laravel\Prompts\ConfirmPrompt;

class MediaCetakController extends Controller
{
    // public function dashboard()
    // {
    //     return view('MediaCetak', [
    //         "title" => "Dashboard"
    //     ]);
    // }

    public function dash()
    {
        return view('dashboard', [
            "title" => "Dashboard"
        ]);
    }

    public function poster()
    {
        $data = collect(DB::table('posters')->get());
        return view('poster', [
            "title" => "Poster",
            'posters' => $data
        ]);
    }

    public function PesanPoster(string $id)
    {
        $pesanposter = poster::find($id);
        return view('pilih-poster', [
            'title' => 'Pesan',
            'pesanposter' => $pesanposter
        ]);
    }

    public function TambahPoster(Request $request, $id)
    {
        $this->validate($request, [
            'nama_puskesmas' => 'required',
            'jumlah_pesanan' => 'required',
            'keterangan'   => 'required'
        ]);

        $poster = poster::where('id', $id)->first();
        if(!$poster){
            //Tambah Pesan Error Poster Tidak Tersedia
            return redirect()->route('Poster');
        }

        if($poster->jumlah < $request->jumlah_pesanan){
              //Jumlah Pesan Melebihi Batas
              return redirect()->route('Poster');
        }

        $poster->jumlah = $poster->jumlah - $request->jumlah_pesanan;
        $poster->save();

        datacart::create([
            'nama_puskesmas' => $request->nama_puskesmas,
            'jumlah_pesanan' => $request->jumlah_pesanan,
            'keterangan' => $request->keterangan,
            'id_pesanan' => $id
        ]);

        return redirect()->route('Poster');
    }

    public function leaflet()
    {
        $data = collect(DB::table('leaflets')->get());
        return view('leaflet', [
            "title" => "Leaflet",
            "leaflets" => $data
        ]);
    }

    public function PesanLeaflet(string $id)
    {
        $pesanleaflet = leaflet::find($id);
        return view('pilih-leaflet', [
            'title' => 'Pesan',
            'pesanleaflet' => $pesanleaflet
        ]);
    }

    public function TambahLeaflet(Request $request, $id)
    {
        $this->validate($request, [
            'nama_puskesmas'     => 'required',
            'jumlah_pesanan'     => 'required',
            'keterangan'   => 'required'
        ]);

        $leaflet = leaflet::where('id', $id)->first();
        if(!$leaflet){
            //Tambah Pesan Error Poster Tidak Tersedia
            return redirect()->route('Leaflet');
        }

        if($leaflet->jumlah < $request->jumlah_pesanan){
              //Jumlah Pesan Melebihi Batas
              return redirect()->route('Leaflet');
        }

        $leaflet->jumlah = $leaflet->jumlah - $request->jumlah_pesanan;
        $leaflet->save();

        datacart::create([
            'nama_puskesmas'     => $request->nama_puskesmas,
            'jumlah_pesanan'     => $request->jumlah_pesanan,
            'keterangan'   => $request->keterangan,
            'id_pesanan' => $id
        ]);

        return redirect()->route('Leaflet');
    }
}
