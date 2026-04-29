@extends('layouts.app')
@section('title', 'Detail KRS')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Detail KRS</h1>
    <div>
        <a href="/krs/{{ $krsId }}/edit" class="btn btn-warning btn-sm mr-1"><i class="fas fa-edit mr-1"></i>Edit</a>
        <a href="{{ route('krs.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i>Kembali</a>
    </div>
</div>

<div id="pageLoader" class="text-center py-5">
    <div class="spinner-border text-primary"></div>
    <p class="mt-2 text-muted">Memuat data...</p>
</div>

<div id="pageContent" style="display:none">
<div class="row">
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Informasi Mahasiswa</h6></div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr><th width="140">NIM</th><td id="dNim">-</td></tr>
                    <tr><th>Nama</th><td id="dNama">-</td></tr>
                    <tr><th>Jurusan</th><td id="dJurusan">-</td></tr>
                    <tr><th>Angkatan</th><td id="dAngkatan">-</td></tr>
                    <tr><th>Pembimbing</th><td id="dPembimbing">-</td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Informasi KRS</h6></div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr><th width="140">Tahun Akademik</th><td id="dTahun">-</td></tr>
                    <tr><th>Semester</th><td id="dSemester">-</td></tr>
                    <tr><th>Status</th><td id="dStatus">-</td></tr>
                    <tr><th>Jumlah MK</th><td id="dJmlMk">-</td></tr>
                    <tr><th>Total SKS</th><td id="dTotalSks">-</td></tr>
                    <tr><th>Dibuat</th><td id="dCreated">-</td></tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Daftar Mata Kuliah yang Diambil</h6></div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-light">
                    <tr><th width="5%">No</th><th>Kode</th><th>Nama Mata Kuliah</th><th>SKS</th><th>Dosen Pengampu</th></tr>
                </thead>
                <tbody id="mkBody"></tbody>
                <tfoot><tr class="table-light font-weight-bold"><td colspan="3" class="text-right">Total SKS:</td><td id="footerSks">-</td><td></td></tr></tfoot>
            </table>
        </div>
    </div>
</div>
</div>
@endsection

@push('scripts')
<script>
const krsId = {{ $krsId }};

$.get(API+'/krs/'+krsId, function(r) {
    const k = r.data;
    const m = k.mahasiswa;

    $('#dNim').text(m.nim);
    $('#dNama').text(m.nama);
    $('#dJurusan').text(m.jurusan);
    $('#dAngkatan').text(m.angkatan);
    $('#dPembimbing').text(m.dosen_pembimbing ? m.dosen_pembimbing.nama : '-');
    $('#dTahun').html('<strong>'+k.tahun_akademik.tahun+'</strong>');
    $('#dSemester').html('<span class="badge badge-primary px-3">Semester '+k.semester+'</span>');

    const cls = {Draft:'secondary',Diajukan:'warning',Disetujui:'success'}[k.status];
    $('#dStatus').html('<span class="badge badge-'+cls+'">'+k.status+'</span>');
    $('#dJmlMk').text(k.krs_mata_kuliah.length+' mata kuliah');
    $('#dCreated').text(k.created_at.substring(0,10));

    let totalSks = 0, rows = '';
    k.krs_mata_kuliah.forEach(function(item, i) {
        const sks = item.mata_kuliah ? item.mata_kuliah.sks : 0;
        totalSks += sks;
        rows += '<tr><td>'+(i+1)+'</td>'+
            '<td><span class="badge badge-primary">'+item.mata_kuliah.kode+'</span></td>'+
            '<td>'+item.mata_kuliah.nama+'</td>'+
            '<td>'+sks+' SKS</td>'+
            '<td>'+(item.dosen ? item.dosen.nama : '-')+'</td></tr>';
    });
    $('#mkBody').html(rows || '<tr><td colspan="5" class="text-center text-muted">Tidak ada mata kuliah</td></tr>');
    $('#dTotalSks').text(totalSks+' SKS');
    $('#footerSks').text(totalSks+' SKS');

    $('#pageLoader').hide();
    $('#pageContent').show();
}).fail(function(xhr) {
    apiFlash('danger', 'Gagal memuat data KRS.');
    $('#pageLoader').html('<p class="text-danger">Gagal memuat data.</p>');
});
</script>
@endpush
