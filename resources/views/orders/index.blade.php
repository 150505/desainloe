<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My Orders - DesainLoe</title>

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
    .btn-primary-custom{
      background: var(--neutral-900);
      border: 1px solid var(--neutral-900);
      color: #fff;
      border-radius: 12px;
      padding: 10px 14px;
      font-weight: 600;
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

        @auth
          <a class="nav-pill" href="{{ route('custom.index') }}">Custom Order</a>
          <a class="nav-pill" href="{{ route('orders.index') }}">My Orders</a>
        @else
          <a class="nav-pill" href="/login?redirect=custom">Custom Order</a>
        @endauth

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

        @auth
          <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button class="nav-pill" type="submit" title="Logout">
              <i class="bi bi-box-arrow-right"></i>
            </button>
          </form>
        @else
          <a class="nav-pill" href="/login" title="Login">Login</a>
          <a class="nav-pill" href="/register" title="Register">Register</a>
        @endauth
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
@endphp

<main class="container py-5 flex-fill">
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
      <div class="section-title h4 mb-1">My Orders</div>
      <div class="muted small">Pantau proses pesanan kamu di sini.</div>
    </div>

    <form method="GET" class="d-flex gap-2">
      <select name="status" class="form-select" style="border-radius:12px;">
  <option value="">Semua status</option>
  <option value="menunggu" @selected(request('status')==='menunggu')>Menunggu</option>
  <option value="diproses" @selected(request('status')==='diproses')>Diproses</option>
  <option value="dikirim"  @selected(request('status')==='dikirim')>Dikirim</option>
  <option value="selesai"  @selected(request('status')==='selesai')>Selesai</option>
</select>
      <button class="btn btn-outline-custom">Filter</button>
    </form>
  </div>

  @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  @php
    $hasOrders = isset($orders) && $orders->count() > 0;
    $hasCustom = isset($customOrders) && $customOrders->count() > 0;
  @endphp

  @if(!$hasOrders && !$hasCustom)
    <div class="card-soft p-3">
      <div class="text-center p-5">
        <div class="section-title h5 mb-2">Belum ada pesanan</div>
        <div class="muted">Silakan pilih produk dulu ya.</div>
        <a href="/products" class="btn btn-primary-custom mt-3">Lihat Produk</a>
      </div>
    </div>
  @endif

  {{-- ORDERS (Produk jadi) --}}
  @if($hasOrders)
    <div class="card-soft p-3 mb-3">
      <div class="d-flex justify-content-between align-items-center px-2 pb-2">
        <div class="section-title h6 mb-0">Produk</div>
        <div class="muted small">Pesanan produk jadi</div>
      </div>

      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead class="muted">
            <tr>
              <th>Order</th>
              <th>Status</th>
              <th class="text-end">Total</th>
              <th class="text-end">Tanggal</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($orders as $order)
              @php
                [$label, $cls] = $map[$order->status] ?? [ucfirst($order->status), 'text-bg-secondary'];
              @endphp
              <tr>
                <td>
                  <div class="fw-semibold">#{{ $order->order_number }}</div>
                  <div class="muted small">Pesanan produk</div>
                </td>
                <td>
                  <span class="badge {{ $cls }} rounded-pill px-3 py-2">{{ $label }}</span>
                </td>
                <td class="text-end fw-semibold">
                  Rp {{ number_format($order->grand_total ?? 0) }}
                </td>
                <td class="text-end muted small">{{ $order->created_at->format('d M Y') }}</td>
                <td class="text-end">
                  {{-- kalau detail orders.show kamu belum siap, sementara bisa disembunyikan --}}
                  <a class="btn btn-outline-custom btn-sm" href="{{ route('orders.show', $order) }}">
                    Detail <i class="bi bi-arrow-right"></i>
                  </a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      @if(method_exists($orders, 'links'))
        <div class="pt-3">
          {{ $orders->withQueryString()->links() }}
        </div>
      @endif
    </div>
  @endif

  {{-- CUSTOM ORDERS --}}
  @if($hasCustom)
    <div class="card-soft p-3">
      <div class="d-flex justify-content-between align-items-center px-2 pb-2">
        <div class="section-title h6 mb-0">Custom Order</div>
        <div class="muted small">Pesanan custom (via form)</div>
      </div>

      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead class="muted">
            <tr>
              <th>Custom</th>
              <th>Status</th>
              <th class="text-end">Total</th>
              <th class="text-end">Tanggal</th>
              <th class="text-end">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($customOrders as $co)
              @php
                [$label, $cls] = $map[$co->status] ?? [ucfirst($co->status), 'text-bg-secondary'];
                $totalCustom = $co->total_price ?? $co->grand_total ?? 0;
              @endphp
              <tr>
                <td>
                  <div class="fw-semibold">#{{ $co->order_code ?? $co->order_number ?? $co->id }}</div>
                  <div class="muted small">Custom order</div>
                </td>
                <td>
                  <span class="badge {{ $cls }} rounded-pill px-3 py-2">{{ $label }}</span>
                </td>
                <td class="text-end fw-semibold">
                  @if($totalCustom > 0)
                    Rp {{ number_format($totalCustom) }}
                  @else
                    <span class="muted">Menunggu harga</span>
                  @endif
                </td>
                <td class="text-end muted small">{{ $co->created_at->format('d M Y') }}</td>
                <td class="text-end">
                  {{-- kalau kamu punya route custom detail, ganti di sini --}}
                  <span class="muted small">-</span>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      @if(method_exists($customOrders, 'links'))
        <div class="pt-3">
          {{ $customOrders->withQueryString()->links() }}
        </div>
      @endif
    </div>
  @endif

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
