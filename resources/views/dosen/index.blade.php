@extends('layouts.app')
@section('title', 'Data Dosen')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Data Dosen</h1>
    <button class="btn btn-success btn-sm shadow-sm" onclick="openCreate()">
        <i class="fas fa-plus fa-sm mr-1"></i> Tambah Dosen
    </button>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <div class="d-flex flex-wrap align-items-center">
            <div class="input-group input-group-sm mr-2 mb-1" style="width:220px">
                <input type="text" id="srch" class="form-control" placeholder="Cari NIP/Nama/Email...">
                <div class="input-group-append"><button class="btn btn-primary" onclick="load()"><i class="fas fa-search"></i></button></div>
            </div>
            <select id="fPembimbing" class="form-control form-control-sm mr-2 mb-1" style="width:160px" onchange="load()">
                <option value="">Semua Tipe</option>
                <option value="1">Dosen Pembimbing</option>
                <option value="0">Bukan Pembimbing</option>
            </select>
            <button class="btn btn-secondary btn-sm mb-1" onclick="resetFilter()">Reset</button>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr><th>#</th><th>NIP</th><th>Nama</th><th>Email</th><th>Jabatan</th><th>Pembimbing</th><th>Aksi</th></tr>
                </thead>
                <tbody id="tBody"><tr><td colspan="7" class="text-center py-4"><div class="spinner-border text-primary"></div></td></tr></tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white d-flex justify-content-between align-items-center" id="pgn"></div>
</div>

<div class="modal fade" id="cModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Tambah Dosen</h5><button class="close" data-dismiss="modal"><span>&times;</span></button></div>
        <div class="modal-body">
            <form id="cForm">
                <div class="form-group"><label>NIP *</label><input type="text" name="nip" class="form-control" required><div class="api-error text-danger small"></div></div>
                <div class="form-group"><label>Nama *</label><input type="text" name="nama" class="form-control" required><div class="api-error text-danger small"></div></div>
                <div class="form-group"><label>Email *</label><input type="email" name="email" class="form-control" required><div class="api-error text-danger small"></div></div>
                <div class="form-group"><label>Jabatan</label>
                    <select name="jabatan" class="form-control">
                        <option value="">-- Pilih --</option>
                        <option>Lektor Kepala</option><option>Lektor</option><option>Asisten Ahli</option><option>Tenaga Pengajar</option>
                    </select>
                </div>
                <div class="form-group"><div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="cIsPembimbing" name="is_pembimbing" value="1">
                    <label class="custom-control-label" for="cIsPembimbing">Dapat menjadi Dosen Pembimbing</label>
                </div></div>
            </form>
        </div>
        <div class="modal-footer"><button class="btn btn-secondary" data-dismiss="modal">Batal</button><button class="btn btn-primary" onclick="submitCreate()">Simpan</button></div>
    </div></div>
</div>

<div class="modal fade" id="eModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Edit Dosen</h5><button class="close" data-dismiss="modal"><span>&times;</span></button></div>
        <div class="modal-body">
            <form id="eForm">
                <input type="hidden" id="eId">
                <div class="form-group"><label>NIP *</label><input type="text" name="nip" class="form-control" required><div class="api-error text-danger small"></div></div>
                <div class="form-group"><label>Nama *</label><input type="text" name="nama" class="form-control" required><div class="api-error text-danger small"></div></div>
                <div class="form-group"><label>Email *</label><input type="email" name="email" class="form-control" required><div class="api-error text-danger small"></div></div>
                <div class="form-group"><label>Jabatan</label>
                    <select name="jabatan" class="form-control">
                        <option value="">-- Pilih --</option>
                        <option>Lektor Kepala</option><option>Lektor</option><option>Asisten Ahli</option><option>Tenaga Pengajar</option>
                    </select>
                </div>
                <div class="form-group"><div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="eIsPembimbing" name="is_pembimbing" value="1">
                    <label class="custom-control-label" for="eIsPembimbing">Dapat menjadi Dosen Pembimbing</label>
                </div></div>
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
    $('#tBody').html('<tr><td colspan="7" class="text-center py-4"><div class="spinner-border text-primary"></div></td></tr>');
    $.get(API+'/dosen', {page:pg, search:$('#srch').val(), is_pembimbing:$('#fPembimbing').val()}, function(r) {
        let rows = '';
        if (!r.data.length) rows = '<tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data</td></tr>';
        else r.data.forEach(function(d,i) {
            rows += '<tr><td>'+(r.from+i)+'</td><td>'+d.nip+'</td><td><strong>'+d.nama+'</strong></td><td>'+d.email+'</td><td>'+(d.jabatan||'-')+'</td>'+
                '<td>'+(d.is_pembimbing?'<span class="badge badge-success">Ya</span>':'<span class="badge badge-secondary">Tidak</span>')+'</td>'+
                '<td><button class="btn btn-warning btn-sm mr-1" onclick="openEdit('+d.id+')"><i class="fas fa-edit"></i></button>'+
                '<button class="btn btn-danger btn-sm" onclick="del('+d.id+',\''+d.nama.replace(/'/g,"\\'")+'\')"><i class="fas fa-trash"></i></button></td></tr>';
        });
        $('#tBody').html(rows);
        $('#pgn').html(apiPagination(r));
        $('#pgn .page-link[data-page]').on('click', function(e){ e.preventDefault(); load($(this).data('page')); });
    }).fail(function(){ apiFlash('danger','Gagal memuat data.'); });
}

function openCreate() {
    $('#cForm')[0].reset(); $('#cForm .is-invalid').removeClass('is-invalid'); $('#cForm .api-error').text('');
    $('#cModal').modal('show');
}
function submitCreate() {
    const data = {}; $('#cForm [name]').each(function(){ if($(this).is(':checkbox')) data[$(this).attr('name')] = $(this).is(':checked')?1:0; else data[$(this).attr('name')] = $(this).val(); });
    $.ajax({url:API+'/dosen', method:'POST', data:data,
        success:function(r){ $('#cModal').modal('hide'); apiFlash('success',r.message); load(pg); },
        error:function(xhr){ apiShowErrors('#cForm', xhr); }
    });
}
function openEdit(id) {
    $('#eForm')[0].reset(); $('#eForm .is-invalid').removeClass('is-invalid'); $('#eForm .api-error').text('');
    $.get(API+'/dosen/'+id, function(r) {
        const d = r.data; $('#eId').val(id);
        $('#eForm [name]').each(function(){ if(d[$(this).attr('name')]!==undefined && !$(this).is(':checkbox')) $(this).val(d[$(this).attr('name')]); });
        $('#eIsPembimbing').prop('checked', d.is_pembimbing);
        $('#eModal').modal('show');
    });
}
function submitEdit() {
    const id = $('#eId').val(), data = {_method:'PUT'};
    $('#eForm [name]').each(function(){ if($(this).is(':checkbox')) data[$(this).attr('name')] = $(this).is(':checked')?1:0; else data[$(this).attr('name')] = $(this).val(); });
    $.ajax({url:API+'/dosen/'+id, method:'POST', data:data,
        success:function(r){ $('#eModal').modal('hide'); apiFlash('success',r.message); load(pg); },
        error:function(xhr){ apiShowErrors('#eForm', xhr); }
    });
}
function del(id, nama) {
    if (!confirm('Hapus dosen "'+nama+'"?')) return;
    $.ajax({url:API+'/dosen/'+id, method:'DELETE',
        success:function(r){ apiFlash('success',r.message); load(pg); },
        error:function(xhr){ apiFlash('danger', xhr.responseJSON?.message||'Gagal.'); }
    });
}
function resetFilter() { $('#srch').val(''); $('#fPembimbing').val(''); load(1); }
$(function(){ load(); $('#srch').on('keypress', function(e){ if(e.which==13) load(); }); });
</script>
@endpush
