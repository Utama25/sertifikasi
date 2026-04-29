<?php

namespace App\Http\Controllers;

use App\Models\Semester;
use Illuminate\Http\Request;

class SemesterController extends Controller
{
    public function index(Request $request)
    {
        $query = Semester::query();

        if ($search = $request->get('search')) {
            $query->where('tahun_ajaran', 'like', "%$search%");
        }

        $semester = $query->orderByDesc('tahun_ajaran')->orderBy('semester')->paginate(10)->withQueryString();
        return view('semester.index', compact('semester'));
    }

    public function create()
    {
        return view('semester.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tahun_ajaran' => 'required|string|max:9',
            'semester'     => 'required|integer|min:1|max:8',
            'is_aktif'     => 'boolean',
        ]);

        if ($request->boolean('is_aktif')) {
            Semester::where('is_aktif', true)->update(['is_aktif' => false]);
        }

        Semester::create($request->all());
        return redirect()->route('semester.index')->with('success', 'Semester berhasil ditambahkan.');
    }

    public function edit(Semester $semester)
    {
        return view('semester.edit', compact('semester'));
    }

    public function update(Request $request, Semester $semester)
    {
        $request->validate([
            'tahun_ajaran' => 'required|string|max:9',
            'semester'     => 'required|integer|min:1|max:8',
            'is_aktif'     => 'boolean',
        ]);

        if ($request->boolean('is_aktif')) {
            Semester::where('is_aktif', true)->where('id', '!=', $semester->id)->update(['is_aktif' => false]);
        }

        $semester->update([
            'tahun_ajaran' => $request->tahun_ajaran,
            'semester'     => $request->semester,
            'is_aktif'     => $request->boolean('is_aktif'),
        ]);
        return redirect()->route('semester.index')->with('success', 'Semester berhasil diperbarui.');
    }

    public function destroy(Semester $semester)
    {
        $semester->delete();
        return redirect()->route('semester.index')->with('success', 'Semester berhasil dihapus.');
    }
}
