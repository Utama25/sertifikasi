@extends('layouts.app')
@section('title', 'Tahun Akademik')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Tahun Akademik</h1>
    <button class="btn btn-primary btn-sm shadow-sm" onclick="openCreate()">
        <i class="fas fa-plus fa-sm mr-1"></i> Tambah Tahun Akademik
    </button>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <div class="d-flex align-items-center">
            <div class="input-group input-group-sm mr-2" style="width:220px">
                <input type="text" id="srch" class="form-control" placeholder="Cari tahun...">
                <div class="input-group-append"><button class="btn btn-primary" onclick="load()"><i class="fas fa-search"></i></button></div>
            </div>
            <button class="btn btn-secondary btn-sm" onclick="$('#srch').val('');load()">Reset</button>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr><th>#</th><th>Tahun Akademik</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody id="tBody"><tr><td colspan="4" class="text-center py-4"><div class="spinner-border text-primary"></div></td></tr></tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white d-flex justify-content-between align-items-center" id="pgn"></div>
</div>

<div class="modal fade" id="cModal" tabindex="-1">
    <div class="modal-dialog modal-sm"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Tambah Tahun Akademik</h5><button class="close" data-dismiss="modal"><span>&times;</span></button></div>
        <div class="modal-body">
            <form id="cForm">
                <div class="form-group"><label>Tahun Akademik *</label>
                    <input type="text" name="tahun" class="form-control" placeholder="Contoh: 2024/2025" required>
                    <div class="api-error text-danger small"></div>
                </div>
                <div class="form-group"><div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="cIsAktif" name="is_aktif" value="1">
                    <label class="custom-control-label" for="cIsAktif">Jadikan Aktif</label>
                </div><small class="text-muted">Menandai aktif akan menonaktifkan tahun lain.</small></div>
            </form>
        </div>
        <div class="modal-footer"><button class="btn btn-secondary" data-dismiss="modal">Batal</button><button class="btn btn-primary" onclick="submitCreate()">Simpan</button></div>
    </div></div>
</div>

<div class="modal fade" id="eModal" tabindex="-1">
    <div class="modal-dialog modal-sm"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Edit Tahun Akademik</h5><button class="close" data-dismiss="modal"><span>&times;</span></button></div>
        <div class="modal-body">
            <form id="eForm">
                <input type="hidden" id="eId">
                <div class="form-group"><label>Tahun Akademik *</label>
                    <input type="text" name="tahun" class="form-control" required>
                    <div class="api-error text-danger small"></div>
                </div>
                <div class="form-group"><div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="eIsAktif" name="is_aktif" value="1">
                    <label class="custom-control-label" for="eIsAktif">Jadikan Aktif</label>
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
    $('#tBody').html('<tr><td colspan="4" class="text-center py-4"><div class="spinner-border text-primary"></div></td></tr>');
    $.get(API+'/tahun-akademik', {page:pg, search:$('#srch').val()}, function(r) {
        let rows = '';
        if (!r.data.length) rows = '<tr><td colspan="4" class="text-center text-muted py-4">Tidak ada data</td></tr>';
        else r.data.forEach(function(ta,i) {
            const badge = ta.is_aktif ? '<span class="badge badge-success"><i class="fas fa-circle fa-xs mr-1"></i>Aktif</span>' : '<span class="badge badge-secondary">Tidak Aktif</span>';
            rows += '<tr><td>'+(r.from+i)+'</td><td><strong>'+ta.tahun+'</strong></td><td>'+badge+'</td>'+
                '<td><button class="btn btn-warning btn-sm mr-1" onclick="openEdit('+ta.id+')"><i class="fas fa-edit"></i></button>'+
                '<button class="btn btn-danger btn-sm" onclick="del('+ta.id+',\''+ta.tahun+'\')"><i class="fas fa-trash"></i></button></td></tr>';
        });
        $('#tBody').html(rows);
        $('#pgn').html(apiPagination(r));
        $('#pgn .page-link[data-page]').on('click', function(e){ e.preventDefault(); load($(this).data('page')); });
    });
}
function openCreate() {
    $('#cForm')[0].reset(); $('#cForm .is-invalid').removeClass('is-invalid'); $('#cForm .api-error').text('');
    $('#cModal').modal('show');
}
function submitCreate() {
    const data = {tahun:$('#cForm [name=tahun]').val(), is_aktif: $('#cIsAktif').is(':checked')?1:0};
    $.ajax({url:API+'/tahun-akademik', method:'POST', data:data,
        success:function(r){ $('#cModal').modal('hide'); apiFlash('success',r.message); load(pg); },
        error:function(xhr){ apiShowErrors('#cForm', xhr); }
    });
}
function openEdit(id) {
    $.get(API+'/tahun-akademik/'+id, function(r) {
        const ta = r.data; $('#eId').val(id);
        $('#eForm [name=tahun]').val(ta.tahun);
        $('#eIsAktif').prop('checked', ta.is_aktif);
        $('#eForm .is-invalid').removeClass('is-invalid'); $('#eForm .api-error').text('');
        $('#eModal').modal('show');
    });
}
function submitEdit() {
    const id = $('#eId').val();
    const data = {_method:'PUT', tahun:$('#eForm [name=tahun]').val(), is_aktif:$('#eIsAktif').is(':checked')?1:0};
    $.ajax({url:API+'/tahun-akademik/'+id, method:'POST', data:data,
        success:function(r){ $('#eModal').modal('hide'); apiFlash('success',r.message); load(pg); },
        error:function(xhr){ apiShowErrors('#eForm', xhr); }
    });
}
function del(id, tahun) {
    if (!confirm('Hapus tahun akademik "'+tahun+'"?')) return;
    $.ajax({url:API+'/tahun-akademik/'+id, method:'DELETE',
        success:function(r){ apiFlash('success',r.message); load(pg); },
        error:function(xhr){ apiFlash('danger', xhr.responseJSON?.message||'Gagal.'); }
    });
}
$(function(){ load(); $('#srch').on('keypress',function(e){ if(e.which==13) load(); }); });
</script>
@endpush
