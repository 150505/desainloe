<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Product - DesainLoe</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    :root{
      --primary: #8B6F5A;
      --neutral-50: #F7F7F7;
      --neutral-100: #EFEFEF;
      --neutral-900: #111111;
      --muted: #8A8A8A;
    }
    body{ background: var(--neutral-50); color: var(--neutral-900); }

    .nav-wrap{
      background:#fff;
      border-bottom:1px solid rgba(0,0,0,.08);
      position: sticky; top: 0; z-index: 9999;
    }
    .brand{ font-weight:800; letter-spacing:.2px; color:var(--primary); text-decoration:none; }
    .nav-pill{
      border:1px solid rgba(0,0,0,.12);
      border-radius:999px;
      padding:6px 12px;
      font-size:14px;
      color:var(--neutral-900);
      text-decoration:none;
      background:#fff;
    }
    .nav-pill:hover{ background: var(--neutral-100); }

    .search-input{
      background: var(--neutral-100);
      border: 1px solid rgba(0,0,0,.12);
      border-radius: 999px;
      padding: 8px 14px;
      width: 240px;
    }
    .search-input:focus{
      outline: none;
      box-shadow: 0 0 0 .2rem rgba(0,0,0,.08);
      border-color: rgba(0,0,0,.35);
    }

    .btn-primary-custom{
      background:var(--neutral-900);
      border:1px solid var(--neutral-900);
      color:#fff;
      border-radius:12px;
      padding:10px 14px;
      font-weight:600;
    }
    .btn-primary-custom:hover{ opacity:.92; }

    .btn-outline-custom{
      background:transparent;
      border:1px solid rgba(0,0,0,.35);
      color:var(--neutral-900);
      border-radius:12px;
      padding:10px 14px;
      font-weight:600;
    }

    .card-soft{
      background:var(--neutral-100);
      border:1px solid rgba(0,0,0,.08);
      border-radius:16px;
      box-shadow:0 10px 25px rgba(0,0,0,.04);
    }
    .muted{ color: var(--muted); }

    .thumb{
      width:100%;
      aspect-ratio: 4/3;
      border-radius:14px;
      background:#D9D9D9;
      border:1px solid rgba(0,0,0,.08);
      display:flex;
      align-items:center;
      justify-content:center;
      color: rgba(0,0,0,.35);
      overflow:hidden;
    }
    .thumb img{ width:100%; height:100%; object-fit:cover; display:block; }

    .detail-box{
      background: #fff;
      border: 1px solid rgba(0,0,0,.08);
      border-radius: 14px;
      padding: 14px;
    }

    @media (max-width: 576px){
      .search-input{ width: 100%; }
      .search-wrap{ width: 100%; }
    }
  </style>
</head>

<body class="d-flex flex-column min-vh-100">

{{-- Navbar --}}
<div class="nav-wrap">
  <div class="container py-3">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">

      <a class="brand d-flex align-items-center gap-2" href="{{ url('/dashboard') }}">
        <img src="{{ asset('images/Logo_DL.png') }}" alt="DesainLoe" style="height:34px">
        <span>DesainLoe</span>
      </a>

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
            value="{{ request('q','') }}"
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

<main class="container py-5 flex-fill">

  @if (session('message'))
    <div class="alert alert-success">{{ session('message') }}</div>
  @endif

  <div class="row g-4">
    <div class="col-12 col-lg-8">
      <div class="d-flex align-items-end justify-content-between mb-3">
        <div>
          <h2 class="mb-1" style="font-weight:800;">Product</h2>
          <div class="muted small">Pilih produk, lalu add to cart (cart tampil di kanan).</div>
        </div>
      </div>

      <div class="row g-3">
        @forelse($products as $product)
          <div class="col-12 col-md-6 col-xl-4">
            <div class="card-soft p-3 h-100 d-flex flex-column">
              <div class="thumb mb-3">
                @if($product->image)
                  <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
                @else
                  IMG
                @endif
              </div>

              <div class="fw-semibold">{{ $product->name }}</div>
              <div class="muted small mb-2" style="min-height:38px;">
                {{ \Illuminate\Support\Str::limit($product->description ?? 'Deskripsi belum tersedia.', 60) }}
              </div>

              <div class="mb-3 fw-semibold">
                Rp {{ number_format($product->price, 0, ',', '.') }}
              </div>

              <div class="mt-auto">

                <button
                  class="btn btn-outline-custom w-100 mb-2"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#detail-{{ $product->id }}"
                  aria-expanded="false"
                  aria-controls="detail-{{ $product->id }}"
                >
                  Detail
                </button>

                <div class="collapse" id="detail-{{ $product->id }}">
                  <div class="detail-box mb-2">
                    <div class="text-center mb-2">
                      <img src="{{ asset('images/Logo_DL.png') }}" alt="Logo" style="height:26px;">
                    </div>

                    <div class="muted small">
                      <b>Deskripsi Lengkap</b><br>
                      {{ $product->description ?? 'Deskripsi belum tersedia.' }}
                      <br><br>
                      <b>Info</b><br>
                      Produk bisa custom sablon sesuai kebutuhan kamu.
                    </div>

                    <div class="text-center mt-3">
                      <img src="{{ asset('images/Logo_DL.png') }}" alt="Logo" style="height:20px; opacity:.7;">
                    </div>
                  </div>
                </div>

                <form method="POST" action="{{ route('cart.add') }}" class="d-flex gap-2">
                  @csrf
                  <input type="hidden" name="product_id" value="{{ $product->id }}">
                  <input type="hidden" name="qty" value="1">
                  <button class="btn btn-primary-custom w-100" type="submit">Add to Cart</button>
                </form>

                <form method="POST" action="{{ route('buy.now') }}" class="mt-2">
                  @csrf
                  <input type="hidden" name="product_id" value="{{ $product->id }}">
                  <input type="hidden" name="qty" value="1">
                  <button class="btn btn-outline-custom w-100" type="submit">Buy Now</button>
                </form>

              </div>
            </div>
          </div>
        @empty
          <div class="col-12">
            <div class="card-soft p-4 text-center muted">
              <b>Products</b> yang anda inginkan saat ini belum tersedia
            </div>
          </div>
        @endforelse
      </div>

      <div class="mt-4">
        {{ $products->links() }}
      </div>
    </div>

    <div class="col-12 col-lg-4" id="cart">
      <div class="card-soft p-4">
        <h4 class="text-center mb-3" style="font-weight:800;">Cart</h4>

        @php $total = 0; @endphp

        @if(empty($cart))
          <div class="muted text-center">Cart masih kosong.</div>
        @else
          <div class="d-flex flex-column gap-3">
            @foreach($cart as $item)
              @php
                $subtotal = $item['price'] * $item['qty'];
                $total += $subtotal;
              @endphp

              <div class="card-soft p-3">
                <div class="d-flex gap-3">
                  <div class="thumb" style="width:84px; aspect-ratio:1/1; border-radius:14px;">
                    @if(!empty($item['image']))
                      <img src="{{ asset('storage/'.$item['image']) }}" alt="{{ $item['name'] }}">
                    @else
                      IMG
                    @endif
                  </div>

                  <div class="flex-grow-1">
                    <div class="fw-semibold">{{ $item['name'] }}</div>
                    <div class="muted small mb-2">Rp {{ number_format($item['price'], 0, ',', '.') }}</div>

                    <form method="POST" action="{{ route('cart.update') }}" class="d-flex align-items-center gap-2">
                      @csrf
                      <input type="hidden" name="product_id" value="{{ $item['product_id'] }}">
                      <input
                        name="qty"
                        type="number"
                        min="1"
                        value="{{ $item['qty'] }}"
                        class="form-control"
                        style="width:82px; border-radius:12px; background:var(--neutral-100);"
                      >
                      <button class="btn btn-outline-custom btn-sm" type="submit">Update</button>
                    </form>

                    <form method="POST" action="{{ route('cart.remove') }}" class="mt-2">
                      @csrf
                      <input type="hidden" name="product_id" value="{{ $item['product_id'] }}">
                      <button class="btn btn-outline-custom btn-sm w-100" type="submit">Remove</button>
                    </form>

                    <div class="mt-2 small">
                      Subtotal: <b>Rp {{ number_format($subtotal, 0, ',', '.') }}</b>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>

          <hr>

          <div class="d-flex justify-content-between">
            <span class="fw-semibold">Total</span>
            <span class="fw-semibold">Rp {{ number_format($total, 0, ',', '.') }}</span>
          </div>

          <form method="POST" action="{{ route('cart.clear') }}" class="mt-3">
            @csrf
            <button class="btn btn-outline-custom w-100" type="submit">Clear Cart</button>
          </form>

          <a href="{{ route('wa.order') }}" class="btn btn-primary-custom w-100 mt-2">Continue to WhatsApp</a>
        @endif
      </div>
    </div>

  </div>

  <div class="mt-5">
    <div class="card-soft p-4 p-md-5">
      <h3 class="mb-2" style="font-weight:800;">Order Your Favorites Easily!</h3>
      <div class="muted">Select your desired product and connect with us directly.</div>

      <div class="mt-4">
        <a class="btn btn-primary-custom" href="https://www.tokopedia.com/desainloe" target="_blank" rel="noopener">
          Order via Tokopedia
        </a>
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
          <a href="#" class="text-decoration-none muted">Terms of Service</a>
          <a href="#" class="text-decoration-none muted">Privacy Policy</a>
          <a href="#" class="text-decoration-none muted">Contact Us</a>
        </div>
      </div>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
