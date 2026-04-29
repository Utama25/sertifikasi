@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
    <span id="tahunAktifBadge"></span>
</div>

<div class="row">
    @foreach([['primary','user-graduate','Total Mahasiswa','mahasiswa'],['success','chalkboard-teacher','Total Dosen','dosen'],['info','book','Total Mata Kuliah','mataKuliah'],['warning','file-alt','Total KRS','krs']] as [$c,$i,$l,$k])
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-{{ $c }} shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-{{ $c }} text-uppercase mb-1">{{ $l }}</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800 stat-{{ $k }}">
                            <span class="spinner-border spinner-border-sm text-{{ $c }}"></span>
                        </div>
                    </div>
                    <div class="col-auto"><i class="fas fa-{{ $i }} fa-2x text-gray-300"></i></div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row">
    <div class="col-xl-8 col-lg-7">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Jumlah KRS per Semester</h6>
            </div>
            <div class="card-body"><div class="chart-bar"><canvas id="myBarChart"></canvas></div></div>
        </div>
    </div>
    <div class="col-xl-4 col-lg-5">
        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Status KRS</h6></div>
            <div class="card-body">
                <div class="chart-pie pt-4 pb-2"><canvas id="myPieChart"></canvas></div>
                <div class="mt-4 text-center small">
                    <span class="mr-2"><i class="fas fa-circle text-secondary"></i> Draft</span>
                    <span class="mr-2"><i class="fas fa-circle text-warning"></i> Diajukan</span>
                    <span class="mr-2"><i class="fas fa-circle text-success"></i> Disetujui</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-7 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">KRS Terbaru</h6>
                <a href="{{ route('krs.index') }}" class="btn btn-primary btn-sm">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="thead-light">
                            <tr><th>Mahasiswa</th><th>Tahun Akademik</th><th>Sem</th><th>Status</th></tr>
                        </thead>
                        <tbody id="krsRecentBody">
                            <tr><td colspan="4" class="text-center py-3"><div class="spinner-border spinner-border-sm text-primary"></div></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5 mb-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Rekap Status KRS</h6></div>
            <div class="card-body" id="rekapBody">
                <div class="text-center py-3"><div class="spinner-border spinner-border-sm text-primary"></div></div>
            </div>
        </div>
        <div class="card shadow mb-4">
            <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Menu Cepat</h6></div>
            <div class="card-body">
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-primary btn-block mb-2"><i class="fas fa-plus mr-1"></i> Tambah Mahasiswa</a>
                <a href="{{ route('dosen.index') }}" class="btn btn-success btn-block mb-2"><i class="fas fa-plus mr-1"></i> Tambah Dosen</a>
                <a href="{{ route('mata-kuliah.index') }}" class="btn btn-info btn-block mb-2"><i class="fas fa-plus mr-1"></i> Tambah Mata Kuliah</a>
                <a href="{{ route('krs.create') }}" class="btn btn-warning btn-block"><i class="fas fa-plus mr-1"></i> Buat KRS Baru</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/vendor/chart.js/Chart.min.js') }}"></script>
<script>
let barChart, pieChart;
$.get(API + '/dashboard', function(d) {
    $('.stat-mahasiswa').text(d.stats.mahasiswa);
    $('.stat-dosen').text(d.stats.dosen);
    $('.stat-mataKuliah').text(d.stats.mataKuliah);
    $('.stat-krs').text(d.stats.krs);

    if (d.tahunAktif) {
        $('#tahunAktifBadge').html('<span class="badge badge-success p-2 shadow-sm"><i class="fas fa-circle fa-xs mr-1"></i>Tahun Aktif: <strong>'+d.tahunAktif.tahun+'</strong></span>');
    }

    if (barChart) barChart.destroy();
    barChart = new Chart(document.getElementById('myBarChart'), {
        type:'bar',
        data:{ labels:d.chartLabels, datasets:[{label:'Jumlah KRS',backgroundColor:'#4e73df',hoverBackgroundColor:'#2e59d9',data:d.chartData}]},
        options:{ maintainAspectRatio:false,layout:{padding:{left:10,right:25,top:25,bottom:0}},
            scales:{xAxes:[{gridLines:{display:false},ticks:{maxTicksLimit:8}}],yAxes:[{ticks:{min:0,maxTicksLimit:5,padding:10},gridLines:{color:'rgb(234,236,244)'}}]},
            legend:{display:false},tooltips:{backgroundColor:'#fff',bodyFontColor:'#858796',borderColor:'#dddfeb',borderWidth:1,xPadding:15,yPadding:15}}
    });

    if (pieChart) pieChart.destroy();
    pieChart = new Chart(document.getElementById('myPieChart'), {
        type:'doughnut',
        data:{ labels:['Draft','Diajukan','Disetujui'],
            datasets:[{data:d.pieData,backgroundColor:['#858796','#f6c23e','#1cc88a'],hoverBackgroundColor:['#60616f','#dda20a','#17a673']}]},
        options:{maintainAspectRatio:false,legend:{display:false},cutoutPercentage:80,
            tooltips:{backgroundColor:'#fff',bodyFontColor:'#858796',borderColor:'#dddfeb',borderWidth:1,xPadding:15,yPadding:15}}
    });

    let rows = '';
    d.krsRecent.forEach(function(k) {
        const cls = {Draft:'secondary',Diajukan:'warning',Disetujui:'success'}[k.status];
        rows += '<tr><td><strong>'+k.mahasiswa_nama+'</strong><br><small class="text-muted">'+k.mahasiswa_nim+'</small></td><td>'+k.tahun+'</td><td><span class="badge badge-primary">'+k.semester+'</span></td><td><span class="badge badge-'+cls+'">'+k.status+'</span></td></tr>';
    });
    $('#krsRecentBody').html(rows || '<tr><td colspan="4" class="text-center text-muted py-3">Belum ada data KRS</td></tr>');

    const total = Math.max(d.stats.krs, 1);
    const draft = d.pieData[0], diajukan = d.pieData[1], disetujui = d.pieData[2];
    $('#rekapBody').html(
        '<h4 class="small font-weight-bold">Draft <span class="float-right">'+draft+'</span></h4>'+
        '<div class="progress mb-4"><div class="progress-bar bg-secondary" role="progressbar" style="width:'+Math.round(draft/total*100)+'%"></div></div>'+
        '<h4 class="small font-weight-bold">Diajukan <span class="float-right">'+diajukan+'</span></h4>'+
        '<div class="progress mb-4"><div class="progress-bar bg-warning" role="progressbar" style="width:'+Math.round(diajukan/total*100)+'%"></div></div>'+
        '<h4 class="small font-weight-bold">Disetujui <span class="float-right">'+disetujui+'</span></h4>'+
        '<div class="progress mb-0"><div class="progress-bar bg-success" role="progressbar" style="width:'+Math.round(disetujui/total*100)+'%"></div></div>'
    );
}).fail(function() { apiFlash('danger','Gagal memuat data dashboard.'); });
</script>
@endpush
