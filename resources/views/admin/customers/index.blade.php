@extends('admin.layout')

@section('title', 'Customers - Admin DesainLoe')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
  <div>
    <div class="h4 mb-1" style="font-weight:800;">Riwayat Customer</div>
    <div class="muted small">Daftar customer yang pernah melakukan order (produk).</div>
  </div>

  <form method="GET" class="d-flex gap-2" style="min-width:280px;">
    <input
      name="q"
      value="{{ $q }}"
      class="form-control input-soft"
      placeholder="Cari nama / email..."
    >
    <button class="btn btn-outline-custom">Cari</button>
  </form>
</div>

<div class="card-soft p-3">
  @if($customers->count() === 0)
    <div class="text-center p-5">
      <div class="fw-semibold">Belum ada customer</div>
      <div class="muted small">Customer akan muncul setelah ada order.</div>
    </div>
  @else
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead class="muted">
          <tr>
            <th>Customer</th>
            <th class="text-end">Total Order</th>
            <th class="text-end">Total Belanja</th>
            <th class="text-end">Order Terakhir</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($customers as $c)
            <tr>
              <td>
                <div class="fw-semibold">{{ $c->name }}</div>
                <div class="muted small">{{ $c->email }}</div>
              </td>
              <td class="text-end">{{ $c->orders_count }}</td>
              <td class="text-end fw-semibold">Rp {{ number_format((int)$c->total_spent, 0, ',', '.') }}</td>
              <td class="text-end muted small">
                {{ $c->last_order_at ? \Carbon\Carbon::parse($c->last_order_at)->format('d M Y H:i') : '-' }}
              </td>
              <td class="text-end">
                <a class="btn btn-outline-custom btn-sm" href="{{ route('admin.customers.show', $c->id) }}">
                  Detail <i class="bi bi-arrow-right"></i>
                </a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="pt-3">
      {{ $customers->links() }}
    </div>
  @endif
</div>
@endsection
