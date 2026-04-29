<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $query = Mahasiswa::with('dosenPembimbing');

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn($qb) => $qb
                ->where('nama', 'like', "%$q%")
                ->orWhere('nim', 'like', "%$q%")
                ->orWhere('email', 'like', "%$q%"));
        }
        if ($request->filled('jurusan'))  $query->where('jurusan', $request->jurusan);
        if ($request->filled('angkatan')) $query->where('angkatan', $request->angkatan);

        $perPage = $request->input('per_page', 10);
        return response()->json($query->orderBy('nama')->paginate($perPage));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim'                 => 'required|string|max:20|unique:mahasiswa,nim',
            'nama'                => 'required|string|max:100',
            'email'               => 'required|email|unique:mahasiswa,email',
            'jurusan'             => 'required|string|max:100',
            'angkatan'            => 'required|digits:4',
            'dosen_pembimbing_id' => 'nullable|exists:dosen,id',
        ]);

        $m = Mahasiswa::create($validated);
        return response()->json(['data' => $m->load('dosenPembimbing'), 'message' => 'Mahasiswa berhasil ditambahkan'], 201);
    }

    public function show(Mahasiswa $mahasiswa)
    {
        return response()->json(['data' => $mahasiswa->load('dosenPembimbing')]);
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'nim'                 => 'required|string|max:20|unique:mahasiswa,nim,' . $mahasiswa->id,
            'nama'                => 'required|string|max:100',
            'email'               => 'required|email|unique:mahasiswa,email,' . $mahasiswa->id,
            'jurusan'             => 'required|string|max:100',
            'angkatan'            => 'required|digits:4',
            'dosen_pembimbing_id' => 'nullable|exists:dosen,id',
        ]);

        $mahasiswa->update($validated);
        return response()->json(['data' => $mahasiswa->load('dosenPembimbing'), 'message' => 'Mahasiswa berhasil diperbarui']);
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();
        return response()->json(['message' => 'Mahasiswa berhasil dihapus']);
    }
}
