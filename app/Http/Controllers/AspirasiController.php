<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Aspirasi;
use App\Models\Kategori;

class AspirasiController extends Controller
{
    public function index(Request $request) {
        $title = 'Buat aspirasi';
        $kategoriId = $request->get('kategori');
        $query = Aspirasi::with(['user', 'kategori'])
        ->orderByRaw("FIELD(status, 'menunggu', 'diproses', 'selesai')")
        ->orderBy('created_at', 'desc');

          if (Auth::user()->role == 'admin') {
            if ($kategoriId) {
                $query->where('kategori_id', $kategoriId);
            } 
            $aspirasi = $query->get();
          } else {
            $aspirasi = $query
            ->where('user_id', Auth::id())
            ->get();
          }

          $kategori = Kategori::all();

        return view('aspirasi.index', compact('title', 'aspirasi', 'kategori'));
    }

    public function create()
    {
        $title = 'Buat Aspirasi Baru';
        $kategori = Kategori::all();
        return view('aspirasi.create', compact('title', 'kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'description'=> 'required',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'id_kategori' => 'required|exists:kategori,id'
        ]);

        $photoPath = null;

        if($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('aspirasi', 'public');
        }
        
        Aspirasi::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'photo' => $photoPath,
            'id_kategori' => $request->id_kategori,

        ]);

        return redirect()->route('aspirasi.index')->with('success', 'Aspirasi berhasil dibuat.');
    }

    public function show($id)
    {
        $title='Detail Aspirasi';

        $aspirasi = Aspirasi::findOrFail($id);
        

        return view('aspirasi.show', compact('title', 'aspirasi'));
    }

    public function updateStatus(Request $request, Aspirasi $aspirasi)
    {
        if (Auth::user()->role !== 'admin'){
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:menunggu,diproses,selesai',
        ]);

        $aspirasi->update([
            'status' => $request->status,
        ]);

        return redirect()->route('aspirasi.index')->with('success', 'Status diperbarui.');
    }

}
