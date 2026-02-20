@extends('admin.layout')

@section('title', 'Detail Customer - Admin DesainLoe')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <div class="h4 mb-1" style="font-weight:800;">Detail Customer</div>
    <div class="muted small">{{ $user->name }} • {{ $user->email }}</div>
  </div>

  <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-custom">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

<div class="row g-3 mb-3">
  <div class="col-lg-4">
    <div class="card-soft p-4">
      <div class="muted small">Total Order Produk</div>
      <div class="h4 mb-0" style="font-weight:800;">{{ (int)($statsProduct->orders_count ?? 0) }}</div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card-soft p-4">
      <div class="muted small">Total Belanja (Produk)</div>
      <div class="h4 mb-0" style="font-weight:800;">
        Rp {{ number_format((int)($statsProduct->total_spent ?? 0), 0, ',', '.') }}
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card-soft p-4">
      <div class="muted small">Total Custom Order</div>
      <div class="h4 mb-0" style="font-weight:800;">{{ (int)($statsCustom->custom_count ?? 0) }}</div>
    </div>
  </div>
</div>

<div class="row g-3">
  {{-- RIWAYAT ORDER PRODUK --}}
  <div class="col-lg-7">
    <div class="card-soft p-3">
      <div class="fw-semibold mb-2">Riwayat Order Produk</div>

      @if($orders->count() === 0)
        <div class="text-center p-4 muted">Belum ada order produk.</div>
      @else
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead class="muted">
              <tr>
                <th>Order</th>
                <th>Item</th>
                <th class="text-end">Total</th>
                <th class="text-end">Tanggal</th>
                <th class="text-end">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($orders as $o)
                <tr>
                  <td>
                    <div class="fw-semibold">#{{ $o->order_number ?? ('DL-ORDER-'.$o->id) }}</div>
                    <div class="muted small">Status: {{ $o->status }}</div>
                  </td>
                  <td class="muted small">
                    @foreach($o->items as $it)
                      <div>{{ $it->product?->name ?? '-' }} × {{ $it->qty }}</div>
                    @endforeach
                    <div class="muted small mt-1">Total item: {{ $o->items_count }}</div>
                  </td>
                  <td class="text-end fw-semibold">Rp {{ number_format((int)($o->grand_total ?? 0), 0, ',', '.') }}</td>
                  <td class="text-end muted small">{{ $o->created_at->format('d M Y H:i') }}</td>
                  <td class="text-end">
                    <a class="btn btn-outline-custom btn-sm"
                      href="{{ route('admin.orders.show', ['type' => 'product', 'id' => $o->id]) }}">
                      Detail <i class="bi bi-arrow-right"></i>
                    </a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="pt-3">
          {{ $orders->links() }}
        </div>
      @endif
    </div>
  </div>

  {{-- RIWAYAT CUSTOM ORDER --}}
  <div class="col-lg-5">
    <div class="card-soft p-3">
      <div class="fw-semibold mb-2">Riwayat Custom Order</div>

      @if($customOrders->count() === 0)
        <div class="text-center p-4 muted">Belum ada custom order.</div>
      @else
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead class="muted">
              <tr>
                <th>Custom</th>
                <th>Status</th>
                <th class="text-end">Tanggal</th>
              </tr>
            </thead>
            <tbody>
              @foreach($customOrders as $c)
                <tr>
                  <td class="fw-semibold">#CUSTOM-{{ $c->id }}</td>
                  <td class="muted small">{{ $c->status }}</td>
                  <td class="text-end muted small">{{ $c->created_at->format('d M Y H:i') }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <div class="pt-3">
          {{ $customOrders->links() }}
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
