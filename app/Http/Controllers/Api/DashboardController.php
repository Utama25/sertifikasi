<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Krs;
use App\Models\MataKuliah;
use App\Models\Mahasiswa;
use App\Models\TahunAkademik;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'mahasiswa'  => Mahasiswa::count(),
            'dosen'      => Dosen::count(),
            'mataKuliah' => MataKuliah::count(),
            'krs'        => Krs::count(),
        ];

        $tahunAktif = TahunAkademik::where('is_aktif', true)->first();

        $krsPerSemester = Krs::select('semester', DB::raw('count(*) as total'))
            ->groupBy('semester')->orderBy('semester')
            ->pluck('total', 'semester')->toArray();

        $chartLabels = [];
        $chartData   = [];
        for ($s = 1; $s <= 8; $s++) {
            $chartLabels[] = 'Sem ' . $s;
            $chartData[]   = $krsPerSemester[$s] ?? 0;
        }

        $krsStatus = Krs::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')->pluck('total', 'status')->toArray();

        $pieData = [
            $krsStatus['Draft']     ?? 0,
            $krsStatus['Diajukan']  ?? 0,
            $krsStatus['Disetujui'] ?? 0,
        ];

        $krsRecent = Krs::with(['mahasiswa', 'tahunAkademik'])->latest()->take(5)->get()
            ->map(fn($k) => [
                'id'             => $k->id,
                'mahasiswa_nama' => $k->mahasiswa->nama,
                'mahasiswa_nim'  => $k->mahasiswa->nim,
                'tahun'          => $k->tahunAkademik->tahun,
                'semester'       => $k->semester,
                'status'         => $k->status,
            ]);

        return response()->json(compact(
            'stats', 'tahunAktif', 'chartLabels', 'chartData', 'pieData', 'krsRecent'
        ));
    }
}
