@extends('layouts.app')
@section('title', 'Data Mahasiswa')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data Mahasiswa</h1>
    <button class="btn btn-primary btn-sm shadow-sm" onclick="openCreate()">
        <i class="fas fa-plus fa-sm mr-1"></i> Tambah Mahasiswa
    </button>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <div class="d-flex flex-wrap align-items-center">
            <div class="input-group input-group-sm mr-2 mb-1" style="width:220px">
                <input type="text" id="srch" class="form-control" placeholder="Cari NIM/Nama/Email...">
                <div class="input-group-append">
                    <button class="btn btn-primary" onclick="load()"><i class="fas fa-search"></i></button>
                </div>
            </div>
            <input type="text" id="fJurusan" class="form-control form-control-sm mr-2 mb-1" style="width:180px" placeholder="Filter jurusan..." onchange="load()" onkeypress="if(event.which==13)load()">
            <select id="fAngkatan" class="form-control form-control-sm mr-2 mb-1" style="width:120px" onchange="load()">
                <option value="">Semua Angkatan</option>
            </select>
            <button class="btn btn-secondary btn-sm mb-1" onclick="resetFilter()">Reset</button>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr><th>#</th><th>NIM</th><th>Nama</th><th>Email</th><th>Jurusan</th><th>Angkatan</th><th>Pembimbing</th><th>Aksi</th></tr>
                </thead>
                <tbody id="tBody"><tr><td colspan="8" class="text-center py-4"><div class="spinner-border text-primary"></div></td></tr></tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white d-flex justify-content-between align-items-center" id="pgn"></div>
</div>

{{-- Create Modal --}}
<div class="modal fade" id="cModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Tambah Mahasiswa</h5><button class="close" data-dismiss="modal"><span>&times;</span></button></div>
        <div class="modal-body">
            <form id="cForm">
                <div class="form-group"><label>NIM *</label><input type="text" name="nim" class="form-control" required><div class="api-error text-danger small"></div></div>
                <div class="form-group"><label>Nama *</label><input type="text" name="nama" class="form-control" required><div class="api-error text-danger small"></div></div>
                <div class="form-group"><label>Email *</label><input type="email" name="email" class="form-control" required><div class="api-error text-danger small"></div></div>
                <div class="form-group"><label>Jurusan *</label><input type="text" name="jurusan" class="form-control" required><div class="api-error text-danger small"></div></div>
                <div class="form-group"><label>Angkatan *</label><input type="number" name="angkatan" class="form-control" min="2000" max="2099" required><div class="api-error text-danger small"></div></div>
                <div class="form-group"><label>Dosen Pembimbing</label><select name="dosen_pembimbing_id" id="cDosen" class="form-control"><option value="">-- Pilih --</option></select></div>
            </form>
        </div>
        <div class="modal-footer"><button class="btn btn-secondary" data-dismiss="modal">Batal</button><button class="btn btn-primary" onclick="submitCreate()">Simpan</button></div>
    </div></div>
</div>

{{-- Edit Modal --}}
<div class="modal fade" id="eModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Edit Mahasiswa</h5><button class="close" data-dismiss="modal"><span>&times;</span></button></div>
        <div class="modal-body">
            <form id="eForm">
                <input type="hidden" id="eId">
                <div class="form-group"><label>NIM *</label><input type="text" name="nim" class="form-control" required><div class="api-error text-danger small"></div></div>
                <div class="form-group"><label>Nama *</label><input type="text" name="nama" class="form-control" required><div class="api-error text-danger small"></div></div>
                <div class="form-group"><label>Email *</label><input type="email" name="email" class="form-control" required><div class="api-error text-danger small"></div></div>
                <div class="form-group"><label>Jurusan *</label><input type="text" name="jurusan" class="form-control" required><div class="api-error text-danger small"></div></div>
                <div class="form-group"><label>Angkatan *</label><input type="number" name="angkatan" class="form-control" min="2000" max="2099" required><div class="api-error text-danger small"></div></div>
                <div class="form-group"><label>Dosen Pembimbing</label><select name="dosen_pembimbing_id" id="eDosen" class="form-control"><option value="">-- Pilih --</option></select></div>
            </form>
        </div>
        <div class="modal-footer"><button class="btn btn-secondary" data-dismiss="modal">Batal</button><button class="btn btn-primary" onclick="submitEdit()">Simpan</button></div>
    </div></div>
</div>
@endsection

@push('scripts')
<script>
let pg = 1;

function load(p) {
    pg = p || 1;
    $('#tBody').html('<tr><td colspan="8" class="text-center py-4"><div class="spinner-border text-primary"></div></td></tr>');
    $.get(API+'/mahasiswa', {page:pg, search:$('#srch').val(), jurusan:$('#fJurusan').val(), angkatan:$('#fAngkatan').val()}, function(r) {
        let rows = '';
        if (!r.data.length) { rows = '<tr><td colspan="8" class="text-center text-muted py-4">Tidak ada data</td></tr>'; }
        else r.data.forEach(function(m, i) {
            rows += '<tr><td>'+(r.from+i)+'</td><td>'+m.nim+'</td><td><strong>'+m.nama+'</strong></td><td>'+m.email+'</td><td>'+m.jurusan+'</td><td>'+m.angkatan+'</td><td>'+(m.dosen_pembimbing ? m.dosen_pembimbing.nama : '<span class="text-muted">-</span>')+'</td><td>'+
                '<button class="btn btn-warning btn-sm mr-1" onclick="openEdit('+m.id+')"><i class="fas fa-edit"></i></button>'+
                '<button class="btn btn-danger btn-sm" onclick="del('+m.id+',\''+m.nama.replace(/'/g,"\\'")+'\')" ><i class="fas fa-trash"></i></button></td></tr>';
        });
        $('#tBody').html(rows);
        $('#pgn').html(apiPagination(r, load));
        $('#pgn .page-link[data-page]').on('click', function(e){ e.preventDefault(); load($(this).data('page')); });
    }).fail(function(xhr){ apiFlash('danger','Gagal memuat data.'); });
}

function loadDosen(sel, val) {
    $.get(API+'/dosen', {is_pembimbing:1, per_page:100}, function(r) {
        let opts = '<option value="">-- Pilih --</option>';
        r.data.forEach(function(d){ opts += '<option value="'+d.id+'"'+(val==d.id?' selected':'')+'>'+d.nama+'</option>'; });
        $(sel).html(opts);
    });
}

function loadFilters() {
    const yr = new Date().getFullYear();
    let aOpts = '<option value="">Semua Angkatan</option>';
    for (let y=yr; y>=yr-6; y--) aOpts += '<option value="'+y+'">'+y+'</option>';
    $('#fAngkatan').html(aOpts);
}

function openCreate() {
    $('#cForm')[0].reset(); $('#cForm .is-invalid').removeClass('is-invalid'); $('#cForm .api-error').text('');
    loadDosen('#cDosen', '');
    $('#cModal').modal('show');
}

function submitCreate() {
    const data = {};
    $('#cForm [name]').each(function(){ data[$(this).attr('name')] = $(this).val(); });
    $.ajax({url:API+'/mahasiswa', method:'POST', data:data,
        success:function(r){ $('#cModal').modal('hide'); apiFlash('success',r.message); load(pg); },
        error:function(xhr){ apiShowErrors('#cForm', xhr); }
    });
}

function openEdit(id) {
    $('#eForm')[0].reset(); $('#eForm .is-invalid').removeClass('is-invalid'); $('#eForm .api-error').text('');
    $.get(API+'/mahasiswa/'+id, function(r) {
        const m = r.data; $('#eId').val(id);
        $('#eForm [name]').each(function(){ if(m[$(this).attr('name')]!==undefined) $(this).val(m[$(this).attr('name')]); });
        loadDosen('#eDosen', m.dosen_pembimbing_id);
        $('#eModal').modal('show');
    });
}

function submitEdit() {
    const id = $('#eId').val(), data = {_method:'PUT'};
    $('#eForm [name]').each(function(){ data[$(this).attr('name')] = $(this).val(); });
    $.ajax({url:API+'/mahasiswa/'+id, method:'POST', data:data,
        success:function(r){ $('#eModal').modal('hide'); apiFlash('success',r.message); load(pg); },
        error:function(xhr){ apiShowErrors('#eForm', xhr); }
    });
}

function del(id, nama) {
    if (!confirm('Hapus mahasiswa "'+nama+'"?')) return;
    $.ajax({url:API+'/mahasiswa/'+id, method:'DELETE',
        success:function(r){ apiFlash('success',r.message); load(pg); },
        error:function(xhr){ apiFlash('danger', xhr.responseJSON?.message||'Gagal menghapus.'); }
    });
}

function resetFilter() { $('#srch').val(''); $('#fJurusan').val(''); $('#fAngkatan').val(''); load(1); }

$(function(){ loadFilters(); load(); $('#srch').on('keypress', function(e){ if(e.which==13) load(); }); });
</script>
@endpush
