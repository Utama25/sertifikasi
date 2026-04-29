@extends('layouts.app')
@section('title', 'Data Mata Kuliah')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data Mata Kuliah</h1>
    <button class="btn btn-info btn-sm shadow-sm" onclick="openCreate()">
        <i class="fas fa-plus fa-sm mr-1"></i> Tambah Mata Kuliah
    </button>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <div class="d-flex flex-wrap align-items-center">
            <div class="input-group input-group-sm mr-2 mb-1" style="width:220px">
                <input type="text" id="srch" class="form-control" placeholder="Cari kode/nama...">
                <div class="input-group-append"><button class="btn btn-primary" onclick="load()"><i class="fas fa-search"></i></button></div>
            </div>
            <select id="fSem" class="form-control form-control-sm mr-2 mb-1" style="width:150px" onchange="load()">
                <option value="">Semua Semester</option>
                @for($s=1;$s<=8;$s++)<option value="{{ $s }}">Semester {{ $s }}</option>@endfor
            </select>
            <button class="btn btn-secondary btn-sm mb-1" onclick="resetFilter()">Reset</button>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr><th>#</th><th>Kode</th><th>Nama Mata Kuliah</th><th>SKS</th><th>Semester</th><th>Dosen</th><th>Aksi</th></tr>
                </thead>
                <tbody id="tBody"><tr><td colspan="7" class="text-center py-4"><div class="spinner-border text-primary"></div></td></tr></tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white d-flex justify-content-between align-items-center" id="pgn"></div>
</div>

<div class="modal fade" id="cModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Tambah Mata Kuliah</h5><button class="close" data-dismiss="modal"><span>&times;</span></button></div>
        <div class="modal-body">
            <form id="cForm">
                <div class="row">
                    <div class="col-6"><div class="form-group"><label>Kode *</label><input type="text" name="kode" class="form-control" required><div class="api-error text-danger small"></div></div></div>
                    <div class="col-6"><div class="form-group"><label>SKS *</label><input type="number" name="sks" class="form-control" min="1" max="6" required><div class="api-error text-danger small"></div></div></div>
                </div>
                <div class="form-group"><label>Nama *</label><input type="text" name="nama" class="form-control" required><div class="api-error text-danger small"></div></div>
                <div class="row">
                    <div class="col-6"><div class="form-group"><label>Semester *</label>
                        <select name="semester" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            @for($s=1;$s<=8;$s++)<option value="{{ $s }}">Semester {{ $s }}</option>@endfor
                        </select><div class="api-error text-danger small"></div></div></div>
                    <div class="col-6"><div class="form-group"><label>Dosen</label><select name="dosen_id" id="cDosen" class="form-control"><option value="">-- Pilih --</option></select></div></div>
                </div>
            </form>
        </div>
        <div class="modal-footer"><button class="btn btn-secondary" data-dismiss="modal">Batal</button><button class="btn btn-primary" onclick="submitCreate()">Simpan</button></div>
    </div></div>
</div>

<div class="modal fade" id="eModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Edit Mata Kuliah</h5><button class="close" data-dismiss="modal"><span>&times;</span></button></div>
        <div class="modal-body">
            <form id="eForm">
                <input type="hidden" id="eId">
                <div class="row">
                    <div class="col-6"><div class="form-group"><label>Kode *</label><input type="text" name="kode" class="form-control" required><div class="api-error text-danger small"></div></div></div>
                    <div class="col-6"><div class="form-group"><label>SKS *</label><input type="number" name="sks" class="form-control" min="1" max="6" required><div class="api-error text-danger small"></div></div></div>
                </div>
                <div class="form-group"><label>Nama *</label><input type="text" name="nama" class="form-control" required><div class="api-error text-danger small"></div></div>
                <div class="row">
                    <div class="col-6"><div class="form-group"><label>Semester *</label>
                        <select name="semester" class="form-control" required>
                            <option value="">-- Pilih --</option>
                            @for($s=1;$s<=8;$s++)<option value="{{ $s }}">Semester {{ $s }}</option>@endfor
                        </select><div class="api-error text-danger small"></div></div></div>
                    <div class="col-6"><div class="form-group"><label>Dosen</label><select name="dosen_id" id="eDosen" class="form-control"><option value="">-- Pilih --</option></select></div></div>
                </div>
            </form>
        </div>
        <div class="modal-footer"><button class="btn btn-secondary" data-dismiss="modal">Batal</button><button class="btn btn-primary" onclick="submitEdit()">Simpan</button></div>
    </div></div>
</div>
@endsection

@push('scripts')
<script>
let pg = 1;
function loadDosenOpts(sel, val) {
    $.get(API+'/dosen', {per_page:100}, function(r) {
        let opts = '<option value="">-- Pilih --</option>';
        r.data.forEach(function(d){ opts += '<option value="'+d.id+'"'+(val==d.id?' selected':'')+'>'+d.nama+'</option>'; });
        $(sel).html(opts);
    });
}
function load(p) {
    pg = p || 1;
    $('#tBody').html('<tr><td colspan="7" class="text-center py-4"><div class="spinner-border text-primary"></div></td></tr>');
    $.get(API+'/mata-kuliah', {page:pg, search:$('#srch').val(), semester:$('#fSem').val()}, function(r) {
        let rows = '';
        if (!r.data.length) rows = '<tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data</td></tr>';
        else r.data.forEach(function(m,i) {
            rows += '<tr><td>'+(r.from+i)+'</td><td><span class="badge badge-primary">'+m.kode+'</span></td><td>'+m.nama+'</td><td>'+m.sks+' SKS</td>'+
                '<td><span class="badge badge-info">Sem '+m.semester+'</span></td><td>'+(m.dosen?m.dosen.nama:'-')+'</td>'+
                '<td><button class="btn btn-warning btn-sm mr-1" onclick="openEdit('+m.id+')"><i class="fas fa-edit"></i></button>'+
                '<button class="btn btn-danger btn-sm" onclick="del('+m.id+',\''+m.nama.replace(/'/g,"\\'")+'\')"><i class="fas fa-trash"></i></button></td></tr>';
        });
        $('#tBody').html(rows);
        $('#pgn').html(apiPagination(r));
        $('#pgn .page-link[data-page]').on('click', function(e){ e.preventDefault(); load($(this).data('page')); });
    });
}
function openCreate() {
    $('#cForm')[0].reset(); $('#cForm .is-invalid').removeClass('is-invalid'); $('#cForm .api-error').text('');
    loadDosenOpts('#cDosen',''); $('#cModal').modal('show');
}
function submitCreate() {
    const data = {}; $('#cForm [name]').each(function(){ data[$(this).attr('name')] = $(this).val(); });
    $.ajax({url:API+'/mata-kuliah', method:'POST', data:data,
        success:function(r){ $('#cModal').modal('hide'); apiFlash('success',r.message); load(pg); },
        error:function(xhr){ apiShowErrors('#cForm', xhr); }
    });
}
function openEdit(id) {
    $('#eForm')[0].reset(); $('#eForm .is-invalid').removeClass('is-invalid'); $('#eForm .api-error').text('');
    $.get(API+'/mata-kuliah/'+id, function(r) {
        const m = r.data; $('#eId').val(id);
        $('#eForm [name]').each(function(){ if(m[$(this).attr('name')]!==undefined) $(this).val(m[$(this).attr('name')]); });
        loadDosenOpts('#eDosen', m.dosen_id); $('#eModal').modal('show');
    });
}
function submitEdit() {
    const id = $('#eId').val(), data = {_method:'PUT'};
    $('#eForm [name]').each(function(){ data[$(this).attr('name')] = $(this).val(); });
    $.ajax({url:API+'/mata-kuliah/'+id, method:'POST', data:data,
        success:function(r){ $('#eModal').modal('hide'); apiFlash('success',r.message); load(pg); },
        error:function(xhr){ apiShowErrors('#eForm', xhr); }
    });
}
function del(id, nama) {
    if (!confirm('Hapus mata kuliah "'+nama+'"?')) return;
    $.ajax({url:API+'/mata-kuliah/'+id, method:'DELETE',
        success:function(r){ apiFlash('success',r.message); load(pg); },
        error:function(xhr){ apiFlash('danger', xhr.responseJSON?.message||'Gagal.'); }
    });
}
function resetFilter() { $('#srch').val(''); $('#fSem').val(''); load(1); }
$(function(){ load(); $('#srch').on('keypress',function(e){ if(e.which==13) load(); }); });
</script>
@endpush
