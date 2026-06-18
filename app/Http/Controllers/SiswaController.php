<?php
// app/Http/Controllers/SiswaController.php
namespace App\Http\Controllers;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    public function index(Request $request) {
        $query = Siswa::with('user');
        if ($request->search) $query->where('nama', 'like', "%{$request->search}%")
                                    ->orWhere('kelas', 'like', "%{$request->search}%");
        if ($request->kelas)  $query->where('kelas', $request->kelas);
        $siswa = $query->orderBy('nama')->paginate(10)->withQueryString();
        $kelas = Siswa::select('kelas')->distinct()->orderBy('kelas')->pluck('kelas');
        return view('siswa.index', compact('siswa', 'kelas'));
    }

    public function create() {
        return view('siswa.create');
    }

    public function store(Request $request) {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'kelas'    => 'required|string|max:50',
            'username' => 'required|string|unique:users,username',
            'password' => 'required|string|min:6',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'username' => $request->username,
                'password' => Hash::make($request->password),
                'role'     => 'siswa',
            ]);
            Siswa::create([
                'id_user' => $user->id_user,
                'nama'    => $request->nama,
                'kelas'   => $request->kelas,
                'no_hp'   => $request->no_hp,
            ]);
        });

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    public function edit(Siswa $siswa) {
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa) {
        $request->validate([
            'nama'  => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
        ]);
        $siswa->update($request->only('nama', 'kelas', 'no_hp'));
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    public function destroy(Siswa $siswa) {
        if ($siswa->id_user) User::destroy($siswa->id_user);
        $siswa->delete();
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus!');
    }

    public function show(Siswa $siswa) {
        $siswa->load(['peminjaman.detailPeminjaman.buku', 'peminjaman.pengembalian']);
        return view('siswa.show', compact('siswa'));
    }
}