<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index(Request $request)
    {
        $query = Dosen::query();

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn($qb) => $qb
                ->where('nama', 'like', "%$q%")
                ->orWhere('nip', 'like', "%$q%")
                ->orWhere('email', 'like', "%$q%"));
        }
        if ($request->filled('is_pembimbing')) {
            $query->where('is_pembimbing', (bool)$request->is_pembimbing);
        }

        $perPage = $request->input('per_page', 10);
        return response()->json($query->orderBy('nama')->paginate($perPage));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nip'           => 'required|string|max:20|unique:dosen,nip',
            'nama'          => 'required|string|max:100',
            'email'         => 'required|email|unique:dosen,email',
            'jabatan'       => 'nullable|string|max:50',
            'is_pembimbing' => 'boolean',
        ]);

        $validated['is_pembimbing'] = $request->boolean('is_pembimbing');
        $d = Dosen::create($validated);
        return response()->json(['data' => $d, 'message' => 'Dosen berhasil ditambahkan'], 201);
    }

    public function show(Dosen $dosen)
    {
        return response()->json(['data' => $dosen]);
    }

    public function update(Request $request, Dosen $dosen)
    {
        $validated = $request->validate([
            'nip'           => 'required|string|max:20|unique:dosen,nip,' . $dosen->id,
            'nama'          => 'required|string|max:100',
            'email'         => 'required|email|unique:dosen,email,' . $dosen->id,
            'jabatan'       => 'nullable|string|max:50',
            'is_pembimbing' => 'boolean',
        ]);

        $validated['is_pembimbing'] = $request->boolean('is_pembimbing');
        $dosen->update($validated);
        return response()->json(['data' => $dosen, 'message' => 'Dosen berhasil diperbarui']);
    }

    public function destroy(Dosen $dosen)
    {
        $dosen->delete();
        return response()->json(['message' => 'Dosen berhasil dihapus']);
    }
}
