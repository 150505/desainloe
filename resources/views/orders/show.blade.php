<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Detail Pesanan - DesainLoe</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    :root{
      --primary: #8B6F5A;
      --secondary: #8FAE9A;
      --neutral-50: #F7F7F7;
      --neutral-100: #EFEFEF;
      --neutral-200: #E3E3E3;
      --neutral-900: #111111;
      --muted: #8A8A8A;
    }
    body{ background: var(--neutral-50); color: var(--neutral-900); }
    .nav-wrap{ background:#fff; border-bottom:1px solid rgba(0,0,0,.08); }
    .brand{ font-weight: 800; letter-spacing: .2px; color: var(--primary); text-decoration: none; }
    .nav-pill{
      border: 1px solid rgba(0,0,0,.12);
      border-radius: 999px;
      padding: 6px 12px;
      font-size: 14px;
      color: var(--neutral-900);
      text-decoration: none;
      background: #fff;
    }
    .nav-pill:hover{ background: var(--neutral-100); }
    .search-input{
      background: var(--neutral-100);
      border: 1px solid rgba(0,0,0,.12);
      border-radius: 999px;
      padding: 8px 14px;
      width: 240px;
    }
    .btn-outline-custom{
      background: transparent;
      border: 1px solid rgba(0,0,0,.35);
      color: var(--neutral-900);
      border-radius: 12px;
      padding: 10px 14px;
      font-weight: 600;
    }
    .card-soft{
      background: var(--neutral-100);
      border: 1px solid rgba(0,0,0,.08);
      border-radius: 16px;
      box-shadow: 0 10px 25px rgba(0,0,0,.04);
    }
    .section-title{ font-weight:800; letter-spacing:.2px; }
    .muted{ color: var(--muted); }
    @media (max-width: 576px){
      .search-input{ width: 100%; }
    }
  </style>
</head>

<body class="d-flex flex-column min-vh-100">
{{-- Navbar --}}
<div class="nav-wrap">
  <div class="container py-3">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">

      <a class="brand d-flex align-items-center gap-2" href="/dashboard">
        <img src="{{ asset('images/Logo_DL.png') }}" alt="DesainLoe" style="height:34px">
        <span>DesainLoe</span>
      </a>

      <div class="d-flex flex-wrap align-items-center gap-2">
        <a class="nav-pill" href="/dashboard">Home</a>
        <a class="nav-pill" href="/products">Product</a>

        @if(auth()->check())
          <a class="nav-pill" href="{{ route('custom.index') }}">Custom Order</a>
          <a class="nav-pill" href="{{ route('orders.index') }}">My Orders</a>
        @else
          <a class="nav-pill" href="/login?redirect=custom">Custom Order</a>
        @endif

        <a class="nav-pill" href="/faq">FAQ</a>
        <a class="nav-pill" href="/contact">Contact</a>
      </div>

      <div class="d-flex flex-wrap align-items-center gap-2 ms-auto">
        <form method="GET" action="/products" class="position-relative" style="min-width:220px;">
          <i class="bi bi-search position-absolute"
            style="left:14px; top:50%; transform:translateY(-50%); color: rgba(0,0,0,.45)">
          </i>
          <input name="q" value="{{ request('q','') }}" class="search-input ps-5" type="text" placeholder="Search in Site">
        </form>

        <a class="nav-pill d-flex align-items-center gap-2" href="/products#cart" title="Cart">
          <i class="bi bi-bag"></i>
        </a>

        @if(auth()->check())
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="nav-pill" type="submit" title="Logout">
              <i class="bi bi-box-arrow-right"></i>
            </button>
          </form>
        @else
          <a class="nav-pill" href="/login" title="Login">Login</a>
          <a class="nav-pill" href="/register" title="Register">Register</a>
        @endif
      </div>

    </div>
  </div>
</div>

@php
  $map = [
    'pending' => ['Menunggu', 'text-bg-secondary'],
    'confirmed' => ['Dikonfirmasi', 'text-bg-info'],
    'in_production' => ['Produksi', 'text-bg-warning'],
    'ready' => ['Siap', 'text-bg-primary'],
    'shipped' => ['Dikirim', 'text-bg-dark'],
    'completed' => ['Selesai', 'text-bg-success'],
    'cancelled' => ['Dibatalkan', 'text-bg-danger'],
  ];

  [$label, $cls] = $map[$order->status ?? 'pending'] ?? [ucfirst($order->status ?? 'pending'), 'text-bg-secondary'];

  // aman: items boleh null
  $items = $order->items ?? collect();
@endphp

<main class="container py-5 flex-fill">
  <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
    <div>
      <a href="{{ route('orders.index') }}" class="nav-pill d-inline-flex align-items-center gap-2">
        <i class="bi bi-arrow-left"></i> Kembali
      </a>

      <div class="section-title h4 mt-3 mb-1">
        Pesanan #{{ $order->order_number ?? $order->id }}
      </div>
      <div class="muted small">
        Dibuat: {{ optional($order->created_at)->format('d M Y, H:i') ?? '-' }}
      </div>
    </div>

    <div class="text-end">
      <span class="badge {{ $cls }} rounded-pill px-3 py-2">{{ $label }}</span>
      <div class="muted small mt-1">
        Update terakhir: {{ optional($order->updated_at)->format('d M Y, H:i') ?? '-' }}
      </div>
    </div>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <div class="row g-3">
    <div class="col-lg-7">
      <div class="card-soft p-4">
        <div class="section-title h6 mb-3">Item Pesanan</div>

        <div class="table-responsive">
          <table class="table align-middle">
            <thead class="muted">
              <tr>
                <th>Produk</th>
                <th class="text-end">Qty</th>
                <th class="text-end">Harga</th>
                <th class="text-end">Total</th>
              </tr>
            </thead>
            <tbody>
              @forelse($items as $item)
                @php
                  $qty = (int) ($item->qty ?? 0);
                  $price = (int) ($item->price ?? 0);
                  $lineTotal = $item->total ?? ($price * $qty);
                @endphp
                <tr>
                  <td>
                    <div class="fw-semibold">{{ $item->product->name ?? 'Produk' }}</div>
                    <div class="muted small">
                      @if(!empty($item->variant_id))
                        <span class="muted">Varian ID: {{ $item->variant_id }}</span>
                      @endif
                    </div>
                  </td>
                  <td class="text-end">{{ $qty }}</td>
                  <td class="text-end">Rp {{ number_format($price) }}</td>
                  <td class="text-end">Rp {{ number_format($lineTotal) }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="text-center text-muted py-4">Item pesanan belum tersedia.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="pt-2">
          <div class="d-flex justify-content-between">
            <span class="muted">Subtotal</span>
            <span>Rp {{ number_format($order->subtotal ?? 0) }}</span>
          </div>
          <div class="d-flex justify-content-between">
            <span class="muted">Ongkir</span>
            <span>Rp {{ number_format($order->shipping_cost ?? 0) }}</span>
          </div>
          <div class="d-flex justify-content-between fw-bold mt-2">
            <span>Total</span>
            <span>Rp {{ number_format($order->grand_total ?? 0) }}</span>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card-soft p-4">
        <div class="section-title h6 mb-3">Proses Pesanan</div>

        <div class="d-flex align-items-center gap-2">
          <span class="badge {{ $cls }} rounded-pill px-3 py-2">{{ $label }}</span>
          <span class="muted small">Update terakhir: {{ optional($order->updated_at)->format('d M Y, H:i') ?? '-' }}</span>
        </div>

        <hr>
        <div class="d-flex gap-2">
          <a href="/contact" class="btn btn-outline-custom w-100">
            Butuh Bantuan <i class="bi bi-chat-dots"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</main>

<footer class="mt-auto">
  <div class="container pb-4">
    <div class="card-soft p-4">
      <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
        <div class="muted small">© 2025 DesainLoe By Kelompok 1</div>
        <div class="d-flex gap-4 muted small">
          <a href="#" class="text-decoration-none muted">Terms</a>
          <a href="#" class="text-decoration-none muted">Privacy</a>
          <a href="#" class="text-decoration-none muted">Contact</a>
        </div>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
