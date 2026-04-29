@extends('layouts.app')
@section('title', 'Data Semester')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data Semester</h1>
    <a href="{{ route('semester.create') }}" class="btn btn-primary btn-sm shadow-sm">
        <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Semester
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Semester</h6>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('semester.index') }}" class="mb-3">
            <div class="row">
                <div class="col-md-5 mb-2">
                    <input type="text" name="search" class="form-control form-control-sm"
                           placeholder="Cari tahun ajaran..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3 mb-2">
                    <button type="submit" class="btn btn-primary btn-sm mr-1">
                        <i class="fas fa-search"></i> Filter
                    </button>
                    <a href="{{ route('semester.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-times"></i> Reset
                    </a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover" width="100%">
                <thead class="thead-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Tahun Ajaran</th>
                        <th>Semester</th>
                        <th>Status</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($semester as $i => $sem)
                    <tr class="{{ $sem->is_aktif ? 'table-success' : '' }}">
                        <td>{{ $semester->firstItem() + $i }}</td>
                        <td>{{ $sem->tahun_ajaran }}</td>
                        <td><span class="badge badge-primary">Semester {{ $sem->semester }}</span></td>
                        <td>
                            @if($sem->is_aktif)
                                <span class="badge badge-success"><i class="fas fa-check mr-1"></i>Aktif</span>
                            @else
                                <span class="badge badge-secondary">Tidak Aktif</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('semester.edit', $sem) }}" class="btn btn-warning btn-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('semester.destroy', $sem) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus semester ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted">Tidak ada data semester.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-3">
            <small class="text-muted">Menampilkan {{ $semester->firstItem() }} - {{ $semester->lastItem() }} dari {{ $semester->total() }} semester</small>
            {{ $semester->links() }}
        </div>
    </div>
</div>
@endsection
