<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard - DesainLoe</title>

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

    .brand{
      font-weight: 800;
      letter-spacing: .2px;
      color: var(--primary);
      text-decoration: none;
    }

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

    .product-thumb{
      width:120px;
      height:120px;
      border-radius:16px;
      background:#D9D9D9;
      border:1px solid rgba(0,0,0,.08);
      display:flex;
      align-items:center;
      justify-content:center;
      overflow:hidden;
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

      <!-- Logo -->
      <a class="brand d-flex align-items-center gap-2" href="{{ url('/dashboard') }}">
        <img src="{{ asset('images/Logo_DL.png') }}" alt="DesainLoe" style="height:34px">
        <span>DesainLoe</span>
      </a>

      <!-- Menu -->
      <div class="d-flex flex-wrap align-items-center gap-2">
        <a class="nav-pill" href="{{ url('/dashboard') }}">Home</a>
        <a class="nav-pill" href="{{ url('/products') }}">Product</a>

        @auth
          <a class="nav-pill" href="{{ route('custom.index') }}">Custom Order</a>
          <a class="nav-pill" href="{{ route('orders.index') }}">My Orders</a>
        @else
          <a class="nav-pill" href="{{ url('/login?redirect=custom') }}">Custom Order</a>
        @endauth

        <a class="nav-pill" href="{{ url('/faq') }}">FAQ</a>
        <a class="nav-pill" href="{{ url('/contact') }}">Contact</a>
      </div>

      <div class="d-flex flex-wrap align-items-center gap-2 ms-auto">
        <form method="GET" action="{{ url('/products') }}" class="position-relative" style="min-width:220px;">
          <i class="bi bi-search position-absolute"
             style="left:14px; top:50%; transform:translateY(-50%); color: rgba(0,0,0,.45)">
          </i>
          <input
            name="q"
            value="{{ request('q', '') }}"
            class="search-input ps-5"
            type="text"
            placeholder="Search in Site"
          >
        </form>

        <a class="nav-pill d-flex align-items-center gap-2" href="{{ url('/products#cart') }}" title="Cart">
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
          <a class="nav-pill" href="{{ url('/login') }}" title="Login">Login</a>
          <a class="nav-pill" href="{{ url('/register') }}" title="Register">Register</a>
        @endauth
      </div>

    </div>
  </div>
</div>


{{-- Main Content --}}
<main class="container py-5 flex-fill">
  <div class="mb-4">
    @auth
      <div class="section-title h4 mb-1">Welcome, {{ auth()->user()->name }}</div>
      <div class="muted small">
        Status email:
        @if(auth()->user()->hasVerifiedEmail())
          <span class="badge text-bg-success">Verified</span>
        @else
          <span class="badge text-bg-warning">Not Verified</span>
        @endif
      </div>
    @else
      <div class="section-title h4 mb-1">Welcome to DesainLoe</div>
      <div class="muted small">
        Silakan <a href="{{ url('/login') }}">Login</a> untuk membeli produk.
      </div>
    @endauth
  </div>

  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card-soft p-4">

        <div class="text-center mb-4">
          <div class="section-title h4">Selamat datang di Desain.Loe</div>
          <div class="muted small">
            Mitra terpercaya Anda untuk segala kebutuhan pakaian dan produk custom berkualitas tinggi.
            Kami mengkhususkan diri dalam teknik sablon DTF (Direct to Film) yang revolusioner.
            Keunggulan sablon DTF memungkinkan kami menghasilkan cetakan yang sangat detail, tahan lama,
            dan lentur pada berbagai jenis bahan, mulai dari katun, polyester, hingga bahan sintetis lainnya.
            Hasilnya? Warna yang lebih cerah, gambar yang tidak retak, dan kenyamanan maksimal bagi pemakainya.
          </div>
        </div>

        <div class="card-soft p-4 d-flex flex-column flex-md-row gap-3 align-items-center">
          <div class="product-thumb">
            @if(!empty($product?->image))
              <img
                src="{{ asset('storage/' . $product->image) }}"
                alt="{{ $product->name }}"
                style="width:100%;height:100%;object-fit:cover;display:block;"
              >
            @else
              IMG
            @endif
          </div>

          <div class="flex-grow-1">
            <div class="fw-semibold fs-5">{{ $product->name ?? 'Product Name' }}</div>
            <div class="muted small mb-3">
              {{ $product->description ?? 'Deskripsi produk.' }}
            </div>

            <div class="d-flex gap-2">
              @auth
                <a href="{{ url('/products') }}" class="btn btn-primary-custom">Buy Now</a>
                <a href="{{ url('/products') }}" class="btn btn-outline-custom">Add to Cart</a>
              @else
                <a href="{{ url('/login') }}" class="btn btn-primary-custom">Buy Now</a>
                <a href="{{ url('/login') }}" class="btn btn-outline-custom">Add to Cart</a>
              @endauth
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</main>

{{-- Footer --}}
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

</body>
</html>
