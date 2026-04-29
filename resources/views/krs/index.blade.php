@extends('layouts.app')
@section('title', 'KRS Mahasiswa')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">KRS Mahasiswa</h1>
    <a href="{{ route('krs.create') }}" class="btn btn-warning btn-sm shadow-sm">
        <i class="fas fa-plus fa-sm mr-1"></i> Buat KRS Baru
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <div class="d-flex flex-wrap align-items-center">
            <div class="input-group input-group-sm mr-2 mb-1" style="width:220px">
                <input type="text" id="srch" class="form-control" placeholder="Cari nama/NIM mahasiswa...">
                <div class="input-group-append"><button class="btn btn-primary" onclick="load()"><i class="fas fa-search"></i></button></div>
            </div>
            <select id="fTa" class="form-control form-control-sm mr-2 mb-1" style="width:160px" onchange="load()">
                <option value="">Semua Tahun</option>
            </select>
            <select id="fSem" class="form-control form-control-sm mr-2 mb-1" style="width:130px" onchange="load()">
                <option value="">Semua Semester</option>
                @for($s=1;$s<=8;$s++)<option value="{{ $s }}">Semester {{ $s }}</option>@endfor
            </select>
            <select id="fStatus" class="form-control form-control-sm mr-2 mb-1" style="width:130px" onchange="load()">
                <option value="">Semua Status</option>
                <option>Draft</option><option>Diajukan</option><option>Disetujui</option>
            </select>
            <button class="btn btn-secondary btn-sm mb-1" onclick="resetFilter()">Reset</button>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="thead-light">
                    <tr><th>#</th><th>Mahasiswa</th><th>Tahun Akademik</th><th>Semester</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody id="tBody"><tr><td colspan="6" class="text-center py-4"><div class="spinner-border text-primary"></div></td></tr></tbody>
            </table>
        </div>
    </div>
    <div class="card-footer bg-white d-flex justify-content-between align-items-center" id="pgn"></div>
</div>
@endsection

@push('scripts')
<script>
let pg = 1;
function load(p) {
    pg = p || 1;
    $('#tBody').html('<tr><td colspan="6" class="text-center py-4"><div class="spinner-border text-primary"></div></td></tr>');
    $.get(API+'/krs', {page:pg, search:$('#srch').val(), tahun_akademik_id:$('#fTa').val(), semester:$('#fSem').val(), status:$('#fStatus').val()}, function(r) {
        let rows = '';
        if (!r.data.length) rows = '<tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data KRS</td></tr>';
        else r.data.forEach(function(k,i) {
            const cls = {Draft:'secondary',Diajukan:'warning',Disetujui:'success'}[k.status];
            rows += '<tr><td>'+(r.from+i)+'</td>'+
                '<td><strong>'+k.mahasiswa.nama+'</strong><br><small class="text-muted">'+k.mahasiswa.nim+'</small></td>'+
                '<td>'+k.tahun_akademik.tahun+'</td>'+
                '<td><span class="badge badge-primary">Semester '+k.semester+'</span></td>'+
                '<td><span class="badge badge-'+cls+'">'+k.status+'</span></td>'+
                '<td>'+
                    '<a href="/krs/'+k.id+'" class="btn btn-info btn-sm mr-1"><i class="fas fa-eye"></i></a>'+
                    '<a href="/krs/'+k.id+'/edit" class="btn btn-warning btn-sm mr-1"><i class="fas fa-edit"></i></a>'+
                    '<button class="btn btn-danger btn-sm" onclick="del('+k.id+')"><i class="fas fa-trash"></i></button>'+
                '</td></tr>';
        });
        $('#tBody').html(rows);
        $('#pgn').html(apiPagination(r));
        $('#pgn .page-link[data-page]').on('click', function(e){ e.preventDefault(); load($(this).data('page')); });
    });
}
function del(id) {
    if (!confirm('Hapus KRS ini?')) return;
    $.ajax({url:API+'/krs/'+id, method:'DELETE',
        success:function(r){ apiFlash('success',r.message); load(pg); },
        error:function(xhr){ apiFlash('danger', xhr.responseJSON?.message||'Gagal.'); }
    });
}
function resetFilter() { $('#srch').val(''); $('#fTa').val(''); $('#fSem').val(''); $('#fStatus').val(''); load(1); }

$(function(){
    $.get(API+'/tahun-akademik', {per_page:100}, function(r) {
        let opts = '<option value="">Semua Tahun</option>';
        r.data.forEach(function(ta){ opts += '<option value="'+ta.id+'">'+ta.tahun+(ta.is_aktif?' ★':'')+'</option>'; });
        $('#fTa').html(opts);
    });
    load();
    $('#srch').on('keypress',function(e){ if(e.which==13) load(); });
});
</script>
@endpush
