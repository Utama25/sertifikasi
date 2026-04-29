<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function index(Request $request)
    {
        $query = MataKuliah::with('dosen');

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn($qb) => $qb
                ->where('nama', 'like', "%$q%")
                ->orWhere('kode', 'like', "%$q%"));
        }
        if ($request->filled('semester')) $query->where('semester', $request->semester);

        $perPage = $request->input('per_page', 10);
        return response()->json($query->orderBy('semester')->orderBy('nama')->paginate($perPage));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode'     => 'required|string|max:10|unique:mata_kuliah,kode',
            'nama'     => 'required|string|max:100',
            'sks'      => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:8',
            'dosen_id' => 'nullable|exists:dosen,id',
        ]);

        $mk = MataKuliah::create($validated);
        return response()->json(['data' => $mk->load('dosen'), 'message' => 'Mata kuliah berhasil ditambahkan'], 201);
    }

    public function show(MataKuliah $mataKuliah)
    {
        return response()->json(['data' => $mataKuliah->load('dosen')]);
    }

    public function update(Request $request, MataKuliah $mataKuliah)
    {
        $validated = $request->validate([
            'kode'     => 'required|string|max:10|unique:mata_kuliah,kode,' . $mataKuliah->id,
            'nama'     => 'required|string|max:100',
            'sks'      => 'required|integer|min:1|max:6',
            'semester' => 'required|integer|min:1|max:8',
            'dosen_id' => 'nullable|exists:dosen,id',
        ]);

        $mataKuliah->update($validated);
        return response()->json(['data' => $mataKuliah->load('dosen'), 'message' => 'Mata kuliah berhasil diperbarui']);
    }

    public function destroy(MataKuliah $mataKuliah)
    {
        $mataKuliah->delete();
        return response()->json(['message' => 'Mata kuliah berhasil dihapus']);
    }
}
