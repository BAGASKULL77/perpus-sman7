<?php
// app/Http/Controllers/BukuController.php
namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request) {
        $query = Buku::query();
        if ($request->search)   $query->where('judul', 'like', "%{$request->search}%")
                                      ->orWhere('pengarang', 'like', "%{$request->search}%");
        if ($request->kategori) $query->where('kategori', $request->kategori);
        if ($request->jenis)    $query->where('jenis', $request->jenis);
        $buku = $query->orderBy('judul')->paginate(10)->withQueryString();
        return view('buku.index', compact('buku'));
    }

    public function create() {
        return view('buku.create');
    }

    public function store(Request $request) {
        $request->validate([
            'judul'     => 'required|string|max:255',
            'pengarang' => 'nullable|string|max:255',
            'kategori'  => 'required|in:pelajaran,fiksi,non-fiksi,referensi',
            'jenis'     => 'required|in:literasi,pelajaran',
            'stok'      => 'required|integer|min:0',
        ]);
        Buku::create($request->all());
        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit(Buku $buku) {
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, Buku $buku) {
        $request->validate([
            'judul'    => 'required|string|max:255',
            'kategori' => 'required|in:pelajaran,fiksi,non-fiksi,referensi',
            'jenis'    => 'required|in:literasi,pelajaran',
            'stok'     => 'required|integer|min:0',
        ]);
        $buku->update($request->all());
        return redirect()->route('buku.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    public function destroy(Buku $buku) {
        $buku->delete();
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus!');
    }
}