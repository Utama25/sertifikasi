@extends('layouts.app')
@section('title', 'Edit KRS')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Edit KRS</h1>
    <a href="{{ route('krs.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
</div>

<div id="pageLoader" class="text-center py-5"><div class="spinner-border text-primary"></div><p class="mt-2 text-muted">Memuat data...</p></div>

<div id="pageContent" style="display:none">
<div class="card shadow mb-4">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Data KRS</h6></div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group"><label>Mahasiswa *</label>
                    <select id="mahasiswaId" class="form-control" required><option value="">-- Pilih --</option></select>
                    <div class="api-error text-danger small" id="err-mahasiswa_id"></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group"><label>Tahun Akademik *</label>
                    <select id="tahunAkademikId" class="form-control" required><option value="">-- Pilih --</option></select>
                    <div class="api-error text-danger small" id="err-tahun_akademik_id"></div>
                </div>
            </div>
            <div class="col-md-2">
                <div class="form-group"><label>Semester *</label>
                    <select id="semesterId" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        @for($s=1;$s<=8;$s++)<option value="{{ $s }}">Semester {{ $s }}</option>@endfor
                    </select>
                    <div class="api-error text-danger small" id="err-semester"></div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group"><label>Status</label>
                    <select id="statusId" class="form-control">
                        <option value="Draft">Draft</option>
                        <option value="Diajukan">Diajukan</option>
                        <option value="Disetujui">Disetujui</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Pilih Mata Kuliah</h6>
        <span class="badge badge-info" id="totalSKS">Total SKS: 0</span>
    </div>
    <div class="card-body">
        <div class="mb-2">
            <select id="filterSemMK" class="form-control form-control-sm d-inline-block" style="width:200px">
                <option value="">Semua semester</option>
                @for($s=1;$s<=8;$s++)<option value="{{ $s }}">Semester {{ $s }}</option>@endfor
            </select>
        </div>
        <div class="api-error text-danger small mb-2" id="err-mata_kuliah_ids"></div>
        <div class="table-responsive">
            <table class="table table-bordered table-sm" id="tabelMK">
                <thead class="thead-light">
                    <tr><th width="50">Pilih</th><th>Kode</th><th>Nama</th><th>SKS</th><th>Semester</th><th>Dosen Pengampu</th></tr>
                </thead>
                <tbody id="mkBody"></tbody>
            </table>
        </div>
    </div>
</div>

<div class="mb-4">
    <button class="btn btn-primary" onclick="submitKrs()"><i class="fas fa-save mr-1"></i> Update KRS</button>
    <a href="{{ route('krs.index') }}" class="btn btn-secondary">Batal</a>
</div>
</div>
@endsection

@push('scripts')
<script>
const krsId = {{ $krsId }};
let formData = {}, currentKrs = {};

function updateSKS() {
    let total = 0;
    $('.mk-checkbox:checked').each(function(){ total += parseInt($(this).data('sks')||0); });
    $('#totalSKS').text('Total SKS: '+total);
}

function renderMKTable(selectedMK) {
    let rows = '';
    formData.mataKuliah.forEach(function(mk) {
        const isChecked = selectedMK.includes(mk.id);
        const dosenNama = mk.dosen ? mk.dosen.nama : '<span class="text-muted">-</span>';
        rows += '<tr data-semester="'+mk.semester+'">'+
            '<td class="text-center"><input type="checkbox" class="mk-checkbox" data-id="'+mk.id+'" data-sks="'+mk.sks+'"'+(isChecked?' checked':'')+' ></td>'+
            '<td><span class="badge badge-primary">'+mk.kode+'</span></td>'+
            '<td>'+mk.nama+'</td>'+
            '<td>'+mk.sks+' SKS</td>'+
            '<td>Semester '+mk.semester+'</td>'+
            '<td>'+dosenNama+'</td>'+
        '</tr>';
    });
    $('#mkBody').html(rows);
    updateSKS();
    $(document).on('change','.mk-checkbox', updateSKS);
    $('#filterSemMK').on('change', function(){
        const val = $(this).val();
        $('#tabelMK tbody tr').each(function(){ $(this).toggle(val===''||$(this).data('semester')==val); });
    });
}

function submitKrs() {
    $('.api-error').text('');
    const mkIds = [];
    $('.mk-checkbox:checked').each(function(){ mkIds.push($(this).data('id')); });
    const payload = {
        _method: 'PUT',
        mahasiswa_id: $('#mahasiswaId').val(),
        tahun_akademik_id: $('#tahunAkademikId').val(),
        semester: $('#semesterId').val(),
        status: $('#statusId').val(),
        'mata_kuliah_ids[]': mkIds
    };

    $.ajax({ url: API+'/krs/'+krsId, method:'POST', data: payload,
        success: function(r) { apiFlash('success', r.message); window.location.href = '{{ route("krs.index") }}'; },
        error: function(xhr) {
            if (xhr.status===422 && xhr.responseJSON?.errors) {
                $.each(xhr.responseJSON.errors, function(f,m){ $('#err-'+f).text(m[0]); });
            }
            apiFlash('danger', xhr.responseJSON?.message||'Gagal menyimpan KRS.');
        }
    });
}

$(function(){
    $.when(
        $.get(API+'/krs-form-data'),
        $.get(API+'/krs/'+krsId)
    ).done(function(fdRes, krsRes) {
        formData = fdRes[0];
        currentKrs = krsRes[0].data;

        let mOpts = '<option value="">-- Pilih --</option>';
        formData.mahasiswa.forEach(function(m){ mOpts += '<option value="'+m.id+'"'+(m.id==currentKrs.mahasiswa_id?' selected':'')+'>'+m.nim+' - '+m.nama+'</option>'; });
        $('#mahasiswaId').html(mOpts);

        let tOpts = '<option value="">-- Pilih --</option>';
        formData.tahunAkademik.forEach(function(ta){ tOpts += '<option value="'+ta.id+'"'+(ta.id==currentKrs.tahun_akademik_id?' selected':'')+'>'+ta.tahun+(ta.is_aktif?' ★':'')+'</option>'; });
        $('#tahunAkademikId').html(tOpts);

        $('#semesterId').val(currentKrs.semester);
        $('#statusId').val(currentKrs.status);

        const selectedMK = currentKrs.krs_mata_kuliah.map(function(k){ return k.mata_kuliah_id; });

        renderMKTable(selectedMK);
        $('#pageLoader').hide();
        $('#pageContent').show();
    }).fail(function(){ apiFlash('danger','Gagal memuat data.'); $('#pageLoader').hide(); });
});
</script>
@endpush
