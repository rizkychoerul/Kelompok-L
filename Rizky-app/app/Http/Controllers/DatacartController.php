<?php

namespace App\Http\Controllers;

use App\Models\datacart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DatacartController extends Controller
{
    public function datacart(Request $request)
    {
        $search = $request->input('search');
        $data = datacart::where('nama_puskesmas', 'like', "%$search%")->get();
        return view('data-cart', [
            'title' => 'datacart',
            'datacart' => $data,
        ]);
    }

    public function EditPesanan(string $id)
    {
        $edit_pesan = datacart::find($id);
        return view('edit-data-cart', [
            'title' => 'Edit',
            'edit_pesan' => $edit_pesan
        ]);
    }

    public function UbahPesanan(Request $request, string $id)
    {
        $request->validate([
            'nama_puskesmas' => 'required',
            'jumlah_pesanan' => 'required',
        ]);

        datacart::find($id)->update([
            'nama_puskesmas' => $request->nama_puskesmas,
            'jumlah_pesanan' => $request->jumlah_pesanan
        ]);

        return redirect()->route('Data Pesanan');
    }

    public function HapusPesanan(string $id)
    {
        $hapus_pesanan = datacart::find($id);
        $hapus_pesanan->delete();

        return redirect()->route('Data Pesanan');
    }
}
