@extends('layouts.app')
@section('title', 'Manajemen User')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Manajemen User</h1>
    <button class="btn btn-primary btn-sm shadow-sm" onclick="openCreate()">
        <i class="fas fa-plus fa-sm mr-1"></i> Tambah User
    </button>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <div class="d-flex flex-wrap align-items-center">
            <div class="input-group input-group-sm mr-2 mb-1" style="width:220px">
                <input type="text" id="srch" class="form-control" placeholder="Cari nama/email...">
                <div class="input-group-append"><button class="btn btn-primary" onclick="load()"><i class="fas fa-search"></i></button></div>
            </div>
            <select id="fRole" class="form-control form-control-sm mr-2 mb-1" style="width:140px" onchange="load()">
                <option value="">Semua Role</option>
                <option value="admin">Admin</option>
                <option value="operator">Operator</option>
            </select>
            <button class="btn btn-secondary btn-sm mb-1" onclick="resetFilter()">Reset</button>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr><th>#</th><th>Nama</th><th>Email</th><th>Role</th><th>Dibuat</th><th>Aksi</th></tr>
                </thead>
                <tbody id="tBody"><tr><td colspan="6" class="text-center py-4"><div class="spinner-border text-primary"></div></td></tr></tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white d-flex justify-content-between align-items-center" id="pgn"></div>
</div>

<div class="modal fade" id="cModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Tambah User</h5><button class="close" data-dismiss="modal"><span>&times;</span></button></div>
        <div class="modal-body">
            <form id="cForm">
                <div class="form-group"><label>Nama *</label><input type="text" name="name" class="form-control" required><div class="api-error text-danger small"></div></div>
                <div class="form-group"><label>Email *</label><input type="email" name="email" class="form-control" required><div class="api-error text-danger small"></div></div>
                <div class="form-group"><label>Role *</label>
                    <select name="role" class="form-control" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="admin">Admin</option>
                        <option value="operator">Operator</option>
                    </select><div class="api-error text-danger small"></div>
                </div>
                <div class="form-group"><label>Password *</label><input type="password" name="password" class="form-control" required><div class="api-error text-danger small"></div></div>
                <div class="form-group"><label>Konfirmasi Password *</label><input type="password" name="password_confirmation" class="form-control" required></div>
            </form>
        </div>
        <div class="modal-footer"><button class="btn btn-secondary" data-dismiss="modal">Batal</button><button class="btn btn-primary" onclick="submitCreate()">Simpan</button></div>
    </div></div>
</div>

<div class="modal fade" id="eModal" tabindex="-1">
    <div class="modal-dialog"><div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Edit User</h5><button class="close" data-dismiss="modal"><span>&times;</span></button></div>
        <div class="modal-body">
            <form id="eForm">
                <input type="hidden" id="eId"> <input type="hidden" id="eIsMe">
                <div class="form-group"><label>Nama *</label><input type="text" name="name" class="form-control" required><div class="api-error text-danger small"></div></div>
                <div class="form-group"><label>Email *</label><input type="email" name="email" class="form-control" required><div class="api-error text-danger small"></div></div>
                <div class="form-group"><label>Role *</label>
                    <select name="role" id="eRole" class="form-control" required>
                        <option value="admin">Admin</option>
                        <option value="operator">Operator</option>
                    </select><div class="api-error text-danger small"></div>
                    <small id="eRoleNote" class="text-warning d-none"><i class="fas fa-lock mr-1"></i>Tidak dapat mengubah role akun sendiri.</small>
                </div>
                <hr>
                <div class="form-group"><label>Password Baru <small class="text-muted">(kosongkan jika tidak diubah)</small></label>
                    <input type="password" name="password" class="form-control"><div class="api-error text-danger small"></div></div>
                <div class="form-group"><label>Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control"></div>
            </form>
        </div>
        <div class="modal-footer"><button class="btn btn-secondary" data-dismiss="modal">Batal</button><button class="btn btn-primary" onclick="submitEdit()">Simpan</button></div>
    </div></div>
</div>
@endsection

@push('scripts')
<script>
let pg = 1, myId = {{ Auth::id() }};
function load(p) {
    pg = p || 1;
    $('#tBody').html('<tr><td colspan="6" class="text-center py-4"><div class="spinner-border text-primary"></div></td></tr>');
    $.get(API+'/users', {page:pg, search:$('#srch').val(), role:$('#fRole').val()}, function(r) {
        let rows = '';
        if (!r.data.length) rows = '<tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data</td></tr>';
        else r.data.forEach(function(u,i) {
            const badge = u.role==='admin'?'<span class="badge badge-danger">Admin</span>':'<span class="badge badge-info">Operator</span>';
            const meTag = u.id===myId?' <span class="badge badge-light">Anda</span>':'';
            const delBtn = u.id===myId?'':'<button class="btn btn-danger btn-sm" onclick="del('+u.id+',\''+u.name.replace(/'/g,"\\'")+'\')"><i class="fas fa-trash"></i></button>';
            rows += '<tr><td>'+(r.from+i)+'</td><td><strong>'+u.name+'</strong>'+meTag+'</td><td>'+u.email+'</td><td>'+badge+'</td>'+
                '<td><small class="text-muted">'+u.created_at.substring(0,10)+'</small></td>'+
                '<td><button class="btn btn-warning btn-sm mr-1" onclick="openEdit('+u.id+')"><i class="fas fa-edit"></i></button>'+delBtn+'</td></tr>';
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
    const data = {}; $('#cForm [name]').each(function(){ data[$(this).attr('name')] = $(this).val(); });
    $.ajax({url:API+'/users', method:'POST', data:data,
        success:function(r){ $('#cModal').modal('hide'); apiFlash('success',r.message); load(pg); },
        error:function(xhr){ apiShowErrors('#cForm', xhr); }
    });
}
function openEdit(id) {
    $('#eForm')[0].reset(); $('#eForm .is-invalid').removeClass('is-invalid'); $('#eForm .api-error').text('');
    $.get(API+'/users/'+id, function(r) {
        const u = r.data; $('#eId').val(id); $('#eIsMe').val(u.id===myId?1:0);
        $('#eForm [name=name]').val(u.name); $('#eForm [name=email]').val(u.email); $('#eRole').val(u.role);
        if (u.id===myId) { $('#eRole').prop('disabled',true); $('#eRoleNote').removeClass('d-none'); }
        else { $('#eRole').prop('disabled',false); $('#eRoleNote').addClass('d-none'); }
        $('#eModal').modal('show');
    });
}
function submitEdit() {
    const id = $('#eId').val(), data = {_method:'PUT'};
    $('#eForm [name]').each(function(){ if(!$(this).prop('disabled') && $(this).val()!=='' || $(this).attr('name')==='name'||$(this).attr('name')==='email') data[$(this).attr('name')] = $(this).val(); });
    // always include role even if disabled
    data.role = $('#eRole').val();
    $.ajax({url:API+'/users/'+id, method:'POST', data:data,
        success:function(r){ $('#eModal').modal('hide'); apiFlash('success',r.message); load(pg); },
        error:function(xhr){ apiShowErrors('#eForm', xhr); }
    });
}
function del(id, name) {
    if (!confirm('Hapus user "'+name+'"?')) return;
    $.ajax({url:API+'/users/'+id, method:'DELETE',
        success:function(r){ apiFlash('success',r.message); load(pg); },
        error:function(xhr){ apiFlash('danger', xhr.responseJSON?.message||'Gagal.'); }
    });
}
function resetFilter() { $('#srch').val(''); $('#fRole').val(''); load(1); }
$(function(){ load(); $('#srch').on('keypress',function(e){ if(e.which==13) load(); }); });
</script>
@endpush
