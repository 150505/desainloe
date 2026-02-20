@extends('admin.layout')

@section('title', 'Orders - Admin DesainLoe')

@section('content')
@php
  // 4 status UI (sinkron admin & user)
  $filterOptions = [
    '' => 'Semua status',
    'pending' => 'Menunggu',
    'in_production' => 'Diproses',
    'shipped' => 'Dikirim',
    'completed' => 'Selesai',
  ];

  // DB status -> UI status
  $toUi = function ($dbStatus) {
      return match ($dbStatus) {
          'pending' => 'pending',
          'confirmed', 'in_production', 'ready' => 'in_production',
          'shipped' => 'shipped',
          'completed' => 'completed',
          'cancelled' => 'cancelled',
          default => 'pending',
      };
  };

  // UI label
  $uiLabel = [
    'pending' => 'Menunggu',
    'in_production' => 'Diproses',
    'shipped' => 'Dikirim',
    'completed' => 'Selesai',
    'cancelled' => 'Dibatalkan',
  ];

  // Badge class UI
  $badge = [
    'pending' => 'text-bg-secondary',
    'in_production' => 'text-bg-warning',
    'shipped' => 'text-bg-info',
    'completed' => 'text-bg-success',
    'cancelled' => 'text-bg-danger',
  ];
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
  <div>
    <div class="h4 mb-1" style="font-weight:800;">Orders</div>
    <div class="muted small">Kelola pesanan produk & custom.</div>
  </div>

  <div class="d-flex flex-wrap gap-2">
    <a href="{{ route('admin.orders.create') }}" class="btn btn-primary-custom">
      + Buat Order (Produk)
    </a>

    <form method="GET" class="d-flex gap-2">
      <select name="status" class="form-select input-soft" style="min-width:200px;">
        @foreach($filterOptions as $val => $lbl)
          <option value="{{ $val }}" @selected(request('status')===$val)>{{ $lbl }}</option>
        @endforeach
      </select>
      <button class="btn btn-outline-custom" type="submit">Filter</button>
    </form>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
  <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card-soft p-3">
  @if($orders->count() === 0)
    <div class="text-center p-5">
      <div class="h5 mb-2" style="font-weight:800;">Belum ada pesanan</div>
      <div class="muted">Data order akan muncul di sini.</div>
    </div>
  @else
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead class="muted">
          <tr>
            <th>Kode</th>
            <th>Tipe</th>
            <th>Customer</th>
            <th>Status</th>
            <th class="text-end">Total</th>
            <th class="text-end">Tanggal</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>

        <tbody>
          @foreach($orders as $o)
            @php
              $ui = $toUi($o->status);
              $cls = $badge[$ui] ?? 'text-bg-secondary';
              $lbl = $uiLabel[$ui] ?? $o->status;
            @endphp

            <tr>
              <td>
                <div class="fw-semibold">#{{ $o->code }}</div>
                <div class="muted small">{{ $o->email ?? '-' }}</div>
              </td>

              <td>
                <span class="badge rounded-pill px-3 py-2 {{ $o->type === 'custom' ? 'text-bg-warning text-dark' : 'text-bg-light border' }}">
                  {{ $o->type === 'custom' ? 'Custom' : 'Produk' }}
                </span>
              </td>

              <td>
                <div class="fw-semibold">{{ $o->customer ?? '-' }}</div>
              </td>

              <td>
                <span class="badge rounded-pill px-3 py-2 {{ $cls }}">{{ $lbl }}</span>
              </td>

              <td class="text-end fw-semibold">
                @if(($o->total ?? 0) > 0)
                  Rp {{ number_format($o->total, 0, ',', '.') }}
                @else
                  <span class="muted">-</span>
                @endif
              </td>

              <td class="text-end muted small">
                {{ \Carbon\Carbon::parse($o->created_at)->format('d M Y') }}
              </td>

              <td class="text-end">
                <a class="btn btn-sm btn-outline-custom"
                   href="{{ route('admin.orders.show', ['type' => $o->type, 'id' => $o->id]) }}">
                  Detail
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>

      </table>
    </div>
  @endif
</div>
@endsection
