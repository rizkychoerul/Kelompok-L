<?php

namespace App\Http\Controllers;

use App\Models\poster;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PosterController extends Controller
{
    public function poster(Request $request)
    {
        $search = $request->input('search');
        $data = poster::where('poster', 'like', "%$search%")->get();
        return view('data-poster', [
            'title' => 'Data Poster',
            'poster' => $data
        ]);
    }

    public function create()
    {
        return view('create-poster', [
            'title' => 'Create',
        ]);
    }

    public function tambah(Request $request)
    {
        $this->validate($request, [
            'gambar'     => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'poster'     => 'required',
            'jumlah'   => 'required'
        ]);

        if ($request->has('gambar')) {
            
            $file = $request->file('gambar');
            $extension = $file->getClientOriginalExtension();
            
            $filename = time().'.'.$extension;

            $path = 'public/poster/';
            $file->move($path, $filename);
        }

        poster::create([
            'gambar'     => $path.$filename,
            'poster'     => $request->poster,
            'jumlah'   => $request->jumlah
        ]);

        return redirect()->route('DataPoster');
    }

    public function edit(string $id)
    {
        $editposter = poster::find($id);
        return view('edit-poster', [
            'title' => 'Edit',
            'editposter' => $editposter
        ]);
    }

    public function ubah(Request $request, string $id): RedirectResponse
    {
        $request->validate([
            'gambar'     => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'poster'     => 'required',
            'jumlah'   => 'required' 
        ]);

        if ($request->has('gambar')) {
            
            $file = $request->file('gambar');
            $extension = $file->getClientOriginalExtension();
            
            $filename = time().'.'.$extension;
            
            $path = 'public/poster/';
            $file->move($path, $filename);
        }

        poster::find($id)->update([
            'gambar'     => $path.$filename,
            'poster'     => $request->poster,
            'jumlah'   => $request->jumlah
        ]);

        return redirect()->route('DataPoster');
    }

    public function hapus(string $id)
    {
        $hapusposter = poster::find($id);
        $hapusposter->delete();

        return redirect()->route('DataPoster');
    }
}
