<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TahunAkademik;
use Illuminate\Http\Request;

class TahunAkademikController extends Controller
{
    public function index(Request $request)
    {
        $query = TahunAkademik::query();
        if ($request->filled('search')) {
            $query->where('tahun', 'like', '%' . $request->search . '%');
        }
        $perPage = $request->input('per_page', 10);
        return response()->json($query->orderByDesc('tahun')->paginate($perPage));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun'    => 'required|string|max:9|unique:tahun_akademik,tahun',
            'is_aktif' => 'boolean',
        ]);

        if ($request->boolean('is_aktif')) {
            TahunAkademik::where('is_aktif', true)->update(['is_aktif' => false]);
        }

        $ta = TahunAkademik::create([
            'tahun'    => $validated['tahun'],
            'is_aktif' => $request->boolean('is_aktif'),
        ]);

        return response()->json(['data' => $ta, 'message' => 'Tahun akademik berhasil ditambahkan'], 201);
    }

    public function show(TahunAkademik $tahunAkademik)
    {
        return response()->json(['data' => $tahunAkademik]);
    }

    public function update(Request $request, TahunAkademik $tahunAkademik)
    {
        $validated = $request->validate([
            'tahun'    => 'required|string|max:9|unique:tahun_akademik,tahun,' . $tahunAkademik->id,
            'is_aktif' => 'boolean',
        ]);

        if ($request->boolean('is_aktif')) {
            TahunAkademik::where('is_aktif', true)
                ->where('id', '!=', $tahunAkademik->id)
                ->update(['is_aktif' => false]);
        }

        $tahunAkademik->update([
            'tahun'    => $validated['tahun'],
            'is_aktif' => $request->boolean('is_aktif'),
        ]);

        return response()->json(['data' => $tahunAkademik, 'message' => 'Tahun akademik berhasil diperbarui']);
    }

    public function destroy(TahunAkademik $tahunAkademik)
    {
        $tahunAkademik->delete();
        return response()->json(['message' => 'Tahun akademik berhasil dihapus']);
    }
}
