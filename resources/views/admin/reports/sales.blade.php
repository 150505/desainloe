@extends('admin.layout')

@section('title', 'Grafik Penjualan - Admin DesainLoe')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <div class="h4 mb-1" style="font-weight:800;">Grafik Penjualan</div>
    <div class="muted small">Ringkasan pendapatan dari order yang berstatus <b>Dikirim</b> atau <b>Selesai</b>.</div>
  </div>

  <div class="d-flex flex-wrap gap-2">
    <a href="{{ route('admin.reports.sales', ['range' => 7]) }}"
       class="btn btn-outline-custom {{ $days==7 ? 'active' : '' }}">
      7 Hari
    </a>

    <a href="{{ route('admin.reports.sales', ['range' => 30]) }}"
       class="btn btn-outline-custom {{ $days==30 ? 'active' : '' }}">
      30 Hari
    </a>

    {{-- EXPORT EXCEL --}}
<a href="{{ route('admin.reports.sales.export', ['range' => $days]) }}"
   class="btn btn-primary-custom">
  <i class="bi bi-download"></i> Export Excel
</a>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-4">
    <div class="card-soft p-4">
      <div class="muted small">Total Pendapatan ({{ $days }} hari)</div>
      <div class="h4 mb-0" style="font-weight:800;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card-soft p-4">
      <div class="muted small">Jumlah Order ({{ $days }} hari)</div>
      <div class="h4 mb-0" style="font-weight:800;">{{ $orderCount }}</div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card-soft p-4">
      <div class="muted small">Rata-rata / Hari</div>
      <div class="h4 mb-0" style="font-weight:800;">
        Rp {{ number_format((int)($totalRevenue / max(1,$days)), 0, ',', '.') }}
      </div>
    </div>
  </div>
</div>

<div class="card-soft p-4 mt-3">
  <div style="height:320px;">
    <canvas id="salesChart"></canvas>
  </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const labels = @json($labels);
    const values = @json($values);

    const safeLabels = (labels && labels.length) ? labels : ['-'];
    const safeValues = (values && values.length) ? values : [0];

    const canvas = document.getElementById('salesChart');
    if (!canvas) return;

    const ctx = canvas.getContext('2d');

    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: safeLabels,
        datasets: [{
          label: 'Pendapatan (Rp)',
          data: safeValues,
          borderWidth: 1,
          borderRadius: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: true },
          tooltip: {
            callbacks: {
              label: function(context){
                const v = context.raw || 0;
                return 'Rp ' + Number(v).toLocaleString('id-ID');
              }
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: {
              callback: function(value){
                return 'Rp ' + Number(value).toLocaleString('id-ID');
              }
            }
          }
        }
      }
    });
  });
</script>
@endsection
