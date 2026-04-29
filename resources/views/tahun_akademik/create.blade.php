@extends('layouts.app')
@section('title', 'Tambah Tahun Akademik')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Tambah Tahun Akademik</h1>
    <a href="{{ route('tahun-akademik.index') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Form Tahun Akademik</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('tahun-akademik.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-5">
                    <div class="form-group">
                        <label>Tahun Akademik <span class="text-danger">*</span></label>
                        <input type="text" name="tahun"
                               class="form-control @error('tahun') is-invalid @enderror"
                               value="{{ old('tahun') }}"
                               placeholder="Contoh: 2024/2025"
                               required>
                        <small class="text-muted">Format: YYYY/YYYY (contoh: 2024/2025)</small>
                        @error('tahun')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Status</label>
                        <div class="custom-control custom-switch mt-2">
                            <input type="checkbox" class="custom-control-input" id="isAktif"
                                   name="is_aktif" value="1" {{ old('is_aktif') ? 'checked' : '' }}>
                            <label class="custom-control-label" for="isAktif">Jadikan Tahun Aktif</label>
                        </div>
                        <small class="text-muted">Hanya satu tahun akademik yang bisa aktif.</small>
                    </div>
                </div>
            </div>
            <hr>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="{{ route('tahun-akademik.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
