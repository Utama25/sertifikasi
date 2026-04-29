<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Krs;
use App\Models\KrsMataKuliah;
use App\Models\MataKuliah;
use App\Models\Mahasiswa;
use App\Models\TahunAkademik;
use Illuminate\Http\Request;

class KrsController extends Controller
{
    public function index(Request $request)
    {
        $query = Krs::with(['mahasiswa', 'tahunAkademik']);

        if ($request->filled('search')) {
            $q = $request->search;
            $query->whereHas('mahasiswa', fn($qb) => $qb
                ->where('nama', 'like', "%$q%")
                ->orWhere('nim', 'like', "%$q%"));
        }
        if ($request->filled('tahun_akademik_id')) $query->where('tahun_akademik_id', $request->tahun_akademik_id);
        if ($request->filled('semester'))           $query->where('semester', $request->semester);
        if ($request->filled('status'))             $query->where('status', $request->status);

        $perPage = $request->input('per_page', 10);
        return response()->json($query->orderByDesc('created_at')->paginate($perPage));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_id'      => 'required|exists:mahasiswa,id',
            'tahun_akademik_id' => 'required|exists:tahun_akademik,id',
            'semester'          => 'required|integer|min:1|max:8',
            'status'            => 'required|in:Draft,Diajukan,Disetujui',
            'mata_kuliah_ids'   => 'required|array|min:1',
            'mata_kuliah_ids.*' => 'exists:mata_kuliah,id',
        ]);

        $exists = Krs::where('mahasiswa_id', $request->mahasiswa_id)
            ->where('tahun_akademik_id', $request->tahun_akademik_id)
            ->where('semester', $request->semester)->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Mahasiswa ini sudah memiliki KRS pada tahun akademik dan semester yang dipilih.',
                'errors'  => ['mahasiswa_id' => ['KRS sudah ada untuk kombinasi ini.']],
            ], 422);
        }

        $krs = Krs::create($request->only(['mahasiswa_id', 'tahun_akademik_id', 'semester', 'status']));

        $mataKuliahList = MataKuliah::whereIn('id', $request->mata_kuliah_ids)->pluck('dosen_id', 'id');

        foreach ($request->mata_kuliah_ids as $mkId) {
            KrsMataKuliah::create([
                'krs_id'         => $krs->id,
                'mata_kuliah_id' => $mkId,
                'dosen_id'       => $mataKuliahList[$mkId] ?? null,
            ]);
        }

        return response()->json(['data' => $krs->load(['mahasiswa', 'tahunAkademik']), 'message' => 'KRS berhasil dibuat'], 201);
    }

    public function show(Krs $krs)
    {
        $krs->load(['mahasiswa.dosenPembimbing', 'tahunAkademik', 'krsMataKuliah.mataKuliah', 'krsMataKuliah.dosen']);
        return response()->json(['data' => $krs]);
    }

    public function update(Request $request, Krs $krs)
    {
        $request->validate([
            'mahasiswa_id'      => 'required|exists:mahasiswa,id',
            'tahun_akademik_id' => 'required|exists:tahun_akademik,id',
            'semester'          => 'required|integer|min:1|max:8',
            'status'            => 'required|in:Draft,Diajukan,Disetujui',
            'mata_kuliah_ids'   => 'required|array|min:1',
            'mata_kuliah_ids.*' => 'exists:mata_kuliah,id',
        ]);

        $exists = Krs::where('mahasiswa_id', $request->mahasiswa_id)
            ->where('tahun_akademik_id', $request->tahun_akademik_id)
            ->where('semester', $request->semester)
            ->where('id', '!=', $krs->id)->exists();

        if ($exists) {
            return response()->json([
                'message' => 'Mahasiswa ini sudah memiliki KRS pada tahun akademik dan semester yang dipilih.',
                'errors'  => ['mahasiswa_id' => ['KRS sudah ada untuk kombinasi ini.']],
            ], 422);
        }

        $krs->update($request->only(['mahasiswa_id', 'tahun_akademik_id', 'semester', 'status']));
        $krs->krsMataKuliah()->delete();

        $mataKuliahList = MataKuliah::whereIn('id', $request->mata_kuliah_ids)->pluck('dosen_id', 'id');

        foreach ($request->mata_kuliah_ids as $mkId) {
            KrsMataKuliah::create([
                'krs_id'         => $krs->id,
                'mata_kuliah_id' => $mkId,
                'dosen_id'       => $mataKuliahList[$mkId] ?? null,
            ]);
        }

        return response()->json(['data' => $krs->load(['mahasiswa', 'tahunAkademik']), 'message' => 'KRS berhasil diperbarui']);
    }

    public function destroy(Krs $krs)
    {
        $krs->delete();
        return response()->json(['message' => 'KRS berhasil dihapus']);
    }

    // Support data for forms
    public function formData()
    {
        return response()->json([
            'mahasiswa'     => Mahasiswa::orderBy('nama')->get(['id', 'nim', 'nama']),
            'tahunAkademik' => TahunAkademik::orderByDesc('tahun')->get(),
            'mataKuliah'    => MataKuliah::with('dosen')->orderBy('semester')->orderBy('nama')->get(),
            'dosen'         => Dosen::orderBy('nama')->get(['id', 'nama']),
        ]);
    }
}
