<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Custom Order - DesainLoe</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

{{-- CSS --}}
  <style>
    :root{
      --primary: #8B6F5A;
      --neutral-50: #F7F7F7;
      --neutral-100: #EFEFEF;
      --neutral-900: #111111;
      --muted: #8A8A8A;
    }
    body{ background: var(--neutral-50); color: var(--neutral-900); }

    .nav-wrap{ background:#fff; border-bottom:1px solid rgba(0,0,0,.08); }
    .brand{ font-weight:800; letter-spacing:.2px; color:var(--primary); text-decoration:none; }
    .nav-pill{ border:1px solid rgba(0,0,0,.12); border-radius:999px; padding:6px 12px; font-size:14px; color:var(--neutral-900); text-decoration:none; background:#fff; }
    .nav-pill:hover{ background: var(--neutral-100); }

    .btn-primary-custom{ background:var(--neutral-900); border:1px solid var(--neutral-900); color:#fff; border-radius:12px; padding:10px 14px; font-weight:600; }
    .btn-outline-custom{ background:transparent; border:1px solid rgba(0,0,0,.35); color:var(--neutral-900); border-radius:12px; padding:10px 14px; font-weight:600; }

    .card-soft{ background:var(--neutral-100); border:1px solid rgba(0,0,0,.08); border-radius:16px; box-shadow:0 10px 25px rgba(0,0,0,.04); }
    .muted{ color: var(--muted); }

    .input-soft{
      border-radius: 12px;
      background: var(--neutral-100);
      border: 1px solid rgba(0,0,0,.12);
      padding: 10px 12px;
    }
    .input-soft:focus{
      outline: none;
      box-shadow: 0 0 0 .2rem rgba(0,0,0,.08);
      border-color: rgba(0,0,0,.35);
    }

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

    @media (max-width:576px){ .search-input{ width:100%; } }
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

  {{-- Main content --}}
  <main class="container py-5 flex-fill">
    @if(session('message'))
      <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="row justify-content-center">
      <div class="col-12 col-lg-8">

        <div class="card-soft p-4 p-md-5">
          <h2 class="mb-2" style="font-weight:800;">Custom Order</h2>
          <div class="muted mb-4">
            Upload desain kamu. Custom hanya tersedia untuk <b>Kaos</b>.
          </div>

          <form method="POST" action="{{ route('custom.store') }}" enctype="multipart/form-data">
  @csrf

  <div class="mb-3">
    <label class="form-label fw-semibold">Produk</label>
    <select name="product" id="productSelect" class="form-select input-soft">
      <option value="kaos">Kaos</option>
      <option value="kemeja">Kemeja</option>
      <option value="polo_shirt">Polo Shirt</option>
      <option value="hoodie">Hoodie</option>
      <option value="jaket">Jaket</option>
      <option value="celana">Celana</option>

      <option disabled>──────────</option>

      <option value="tote_bag">Tote Bag</option>
      <option value="pouch">Pouch (Dompet)</option>
      <option value="produk_kain_lain">Produk kain lainnya</option>

      <option disabled>──────────</option>

      <option value="seragam">Seragam</option>
    </select>
    <div class="muted small mt-1">
      Pilih jenis produk yang ingin kamu custom.
    </div>
  </div>

  <div class="row g-3">

    <div class="col-12 col-md-4" id="sizeField">
      <label class="form-label fw-semibold">Ukuran</label>
      <select name="size" class="form-select input-soft">
        <option value="">-</option>
        <option value="S">S</option>
        <option value="M">M</option>
        <option value="L">L</option>
        <option value="XL">XL</option>
        <option value="XXL">XXL</option>
      </select>
    </div>

    <div class="col-12 col-md-4">
      <label class="form-label fw-semibold">Warna</label>
      <input
        name="color"
        class="form-control input-soft"
        placeholder="Contoh: Putih / Hitam"
        value="{{ old('color') }}"
        required
      >
    </div>

    <div class="col-12 col-md-4">
      <label class="form-label fw-semibold">Qty</label>
      <input
        name="qty"
        type="number"
        min="1"
        class="form-control input-soft"
        value="{{ old('qty',1) }}"
        required
      >
    </div>
  </div>

  <div class="mt-3">
    <label class="form-label fw-semibold">Upload File Desain</label>
    <input name="design" type="file" class="form-control input-soft" required>
    <div class="muted small mt-1">
      Format: JPG / PNG / PDF • Max 5MB
    </div>
  </div>

  <div class="mt-3">
    <label class="form-label fw-semibold">Catatan (opsional)</label>
    <textarea
      name="note"
      class="form-control input-soft"
      rows="3"
      placeholder="Contoh: Sablon depan 1 warna, ukuran A4"
    >{{ old('note') }}</textarea>
  </div>

  <button class="btn btn-primary-custom w-100 mt-4" type="submit">
    Submit Custom Order
  </button>
</form>

        </div>

        <div class="card-soft p-4 p-md-5 mt-4">
          <h3 class="mb-2" style="font-weight:800;">Lanjut ke WhatsApp</h3>
          <div class="muted">
            Setelah upload, klik tombol ini untuk kirim detail pesanan ke WhatsApp.
          </div>

          <div class="mt-4">
            <a class="btn btn-primary-custom" href="{{ route('custom.whatsapp') }}">
              Continue to WhatsApp
            </a>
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
            <a href="#" class="text-decoration-none muted">Terms of Service</a>
            <a href="#" class="text-decoration-none muted">Privacy Policy</a>
            <a href="#" class="text-decoration-none muted">Contact Us</a>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <script>
  const productSelect = document.getElementById('productSelect');
  const sizeField = document.getElementById('sizeField');

  const noSizeProducts = ['tote_bag', 'pouch', 'produk_kain_lain'];

  function toggleSizeField() {
    if (noSizeProducts.includes(productSelect.value)) {
      sizeField.style.display = 'none';
    } else {
      sizeField.style.display = 'block';
    }
  }

  productSelect.addEventListener('change', toggleSizeField);
  toggleSizeField();
</script>


</body>
</html>
