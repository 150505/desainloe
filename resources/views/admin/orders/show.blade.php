@extends('admin.layout')

@section('title', 'Detail Pesanan - Admin DesainLoe')

@section('content')
@php
  // ======= STATUS UI (4 saja) =======
  $uiLabel = [
    'pending' => 'Menunggu',
    'processing' => 'Diproses',
    'shipped' => 'Dikirim',
    'completed' => 'Selesai',
  ];

  // DB -> UI (untuk badge & progress kiri)
  $toUi = function ($dbStatus) {
      return match ($dbStatus) {
          'pending' => 'pending',
          'confirmed', 'in_production', 'ready', 'processing' => 'processing',
          'shipped' => 'shipped',
          'completed' => 'completed',
          // kalau ada cancelled, tetap tampil sebagai pending (atau bisa kamu ubah)
          'cancelled' => 'pending',
          default => 'pending',
      };
  };

  $badgeClass = [
    'pending' => 'text-bg-secondary',
    'processing' => 'text-bg-warning',
    'shipped' => 'text-bg-dark',
    'completed' => 'text-bg-success',
  ];

  $uiStatus = $toUi($order->status ?? 'pending');
  $cls = $badgeClass[$uiStatus] ?? 'text-bg-secondary';
  $label = $uiLabel[$uiStatus] ?? ($order->status ?? '-');

  // ======= Progress (kiri) =======
  $steps = ['pending', 'processing', 'shipped', 'completed'];
  $stepLabel = $uiLabel;
  $currentIndex = array_search($uiStatus, $steps);
  if ($currentIndex === false) $currentIndex = -1;

  // ======= Items & total =======
  $items = $order->items ?? collect();
  $itemsSubtotal = 0;
  foreach ($items as $it) {
    $itemsSubtotal += (int) ($it->total ?? ((int)($it->qty ?? 0) * (int)($it->price ?? 0)));
  }
  $grand = (int)($order->grand_total ?? $order->total ?? $itemsSubtotal);
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <div class="h4 mb-1" style="font-weight:800;">Detail Pesanan</div>
    <div class="muted small">Kelola detail & status order.</div>
  </div>

  <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-custom">
    <i class="bi bi-arrow-left"></i> Kembali
  </a>
</div>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
  <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="row g-3">
  {{-- KIRI: Detail --}}
  <div class="col-lg-8">
    <div class="card-soft p-0">
      <div class="p-4">

        <div class="d-flex justify-content-between align-items-start gap-3">
          <div>
            <div class="muted small">Order Number</div>
            <div class="fw-semibold">#{{ $order->order_number ?? ($order->code ?? ('DL-ORDER-'.$order->id)) }}</div>
            <div class="muted small mt-1">
              {{ optional($order->created_at)->format('d M Y H:i') ?? '-' }}
            </div>
          </div>

          <div class="text-end">
            <span class="badge rounded-pill px-3 py-2 {{ $cls }}">{{ $label }}</span>
            <div class="fw-semibold mt-2">Rp {{ number_format($grand, 0, ',', '.') }}</div>
          </div>
        </div>

        <hr>

        {{-- Progress kiri (4 step) --}}
        <div class="mb-4">
          <div class="fw-semibold mb-2">Progres Pesanan</div>

          <div class="d-flex flex-wrap gap-2">
            @foreach($steps as $i => $st)
              @php $active = $i <= $currentIndex; @endphp
              <div class="px-3 py-2 rounded-pill border {{ $active ? 'bg-light' : '' }}">
                <span class="{{ $active ? 'fw-semibold' : 'text-muted' }}">
                  {{ $stepLabel[$st] }}
                </span>
              </div>
              @if($i < count($steps)-1)
                <div class="align-self-center text-muted">→</div>
              @endif
            @endforeach
          </div>
        </div>

        {{-- Items --}}
        <div>
          <div class="fw-semibold mb-2">Item Pesanan</div>

          @if($items->count() === 0)
            <div class="text-muted small">Belum ada item untuk pesanan ini.</div>
          @else
            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead class="muted">
                  <tr>
                    <th>Produk</th>
                    <th class="text-end">Qty</th>
                    <th class="text-end">Harga</th>
                    <th class="text-end">Subtotal</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($items as $it)
                    @php
                      $pname = $it->product?->name ?? ('Product #'.$it->product_id);
                      $qty = (int)($it->qty ?? 0);
                      $price = (int)($it->price ?? 0);
                      $rowTotal = (int)($it->total ?? ($qty * $price));
                    @endphp
                    <tr>
                      <td class="fw-semibold">{{ $pname }}</td>
                      <td class="text-end">{{ $qty }}</td>
                      <td class="text-end">Rp {{ number_format($price, 0, ',', '.') }}</td>
                      <td class="text-end fw-semibold">Rp {{ number_format($rowTotal, 0, ',', '.') }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>

            <div class="d-flex justify-content-between mt-3">
              <span class="fw-semibold">Total</span>
              <span class="fw-semibold">Rp {{ number_format($grand, 0, ',', '.') }}</span>
            </div>
          @endif
        </div>

      </div>
    </div>
  </div>

  {{-- KANAN: Update Status (4 pilihan saja) --}}
  <div class="col-lg-4">
    <div class="card-soft p-0">
      <div class="p-4">

        <div class="fw-semibold mb-2">Update Status</div>
        <div class="muted small mb-3">Ubah proses pesanan.</div>

        <form method="POST" action="{{ route('admin.orders.status', ['type' => $type, 'id' => $order->id]) }}">
          @csrf
          @method('PATCH')

          <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select input-soft" style="border-radius:12px;">
              <option value="pending" @selected($uiStatus === 'pending')>Menunggu</option>
              <option value="processing" @selected($uiStatus === 'processing')>Diproses</option>
              <option value="shipped" @selected($uiStatus === 'shipped')>Dikirim</option>
              <option value="completed" @selected($uiStatus === 'completed')>Selesai</option>
            </select>
          </div>

          <button class="btn btn-primary-custom w-100" type="submit">
            Simpan Status
          </button>
        </form>

      </div>
    </div>
  </div>
</div>
@endsection
