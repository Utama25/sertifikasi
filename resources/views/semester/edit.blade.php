@extends('layouts.app')
@section('title', 'Edit Semester')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit Semester</h1>
    <a href="{{ route('semester.index') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Edit: {{ $semester->label }}</h6>
    </div>
    <div class="card-body">
        <form action="{{ route('semester.update', $semester) }}" method="POST">
            @csrf @method('PUT')
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Tahun Ajaran <span class="text-danger">*</span></label>
                        <input type="text" name="tahun_ajaran" class="form-control @error('tahun_ajaran') is-invalid @enderror"
                               value="{{ old('tahun_ajaran', $semester->tahun_ajaran) }}" required>
                        @error('tahun_ajaran')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Semester <span class="text-danger">*</span></label>
                        <select name="semester" class="form-control @error('semester') is-invalid @enderror" required>
                            @for($s = 1; $s <= 8; $s++)
                                <option value="{{ $s }}"
                                    {{ old('semester', $semester->semester) == $s ? 'selected' : '' }}>
                                    Semester {{ $s }}
                                </option>
                            @endfor
                        </select>
                        @error('semester')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Status</label>
                        <div class="custom-control custom-switch mt-2">
                            <input type="checkbox" class="custom-control-input" id="isAktif"
                                   name="is_aktif" value="1"
                                   {{ old('is_aktif', $semester->is_aktif) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="isAktif">Jadikan Semester Aktif</label>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update
            </button>
            <a href="{{ route('semester.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection
