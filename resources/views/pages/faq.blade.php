<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>FAQ - DesainLoe</title>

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

    .btn-primary-custom{ background:var(--neutral-900); border:1px solid var(--neutral-900); color:#fff; border-radius:12px; padding:10px 14px; font-weight:600; }
    .btn-outline-custom{ background:transparent; border:1px solid rgba(0,0,0,.35); color:var(--neutral-900); border-radius:12px; padding:10px 14px; font-weight:600; }

    .card-soft{ background:var(--neutral-100); border:1px solid rgba(0,0,0,.08); border-radius:16px; box-shadow:0 10px 25px rgba(0,0,0,.04); }
    .muted{ color: var(--muted); }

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

{{-- Main Content --}}
  <main class="container py-5 flex-fill">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-9">

        <div class="card-soft p-4 p-md-5">
          <h2 class="mb-2" style="font-weight:800;">FAQ</h2>
          <div class="muted mb-4">Pertanyaan yang sering ditanyakan tentang DesainLoe.</div>

          <div class="accordion" id="faqAccordion">

            @if(isset($faqs) && $faqs->count())
              @foreach($faqs as $i => $faq)
                @php $collapseId = 'faq' . ($i + 1); @endphp

                <div class="accordion-item {{ $i < ($faqs->count() - 1) ? 'mb-2' : '' }}"
                     style="border-radius:14px; overflow:hidden; border:1px solid rgba(0,0,0,.08);">
                  <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button"
                            data-bs-toggle="collapse"
                            data-bs-target="#{{ $collapseId }}">
                      {{ $faq->question }}
                    </button>
                  </h2>
                  <div id="{{ $collapseId }}" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                    <div class="accordion-body muted">
                      {!! nl2br(e($faq->answer)) !!}
                    </div>
                  </div>
                </div>
              @endforeach

            @else
              {{-- FALLBACK: FAQ lama (tidak dihapus) --}}
              <div class="accordion-item mb-2" style="border-radius:14px; overflow:hidden; border:1px solid rgba(0,0,0,.08);">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                    Apakah bisa custom desain sendiri?
                  </button>
                </h2>
                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body muted">
                    Bisa. Kamu dapat upload desain di halaman <b>Custom Order</b> dan lanjut ke WhatsApp untuk konfirmasi.
                  </div>
                </div>
              </div>

              <div class="accordion-item mb-2" style="border-radius:14px; overflow:hidden; border:1px solid rgba(0,0,0,.08);">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                    Berapa lama proses produksi?
                  </button>
                </h2>
                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body muted">
                    Umumnya 2–5 hari kerja (tergantung jumlah dan tingkat custom). Detail akan dikonfirmasi via WhatsApp.
                  </div>
                </div>
              </div>

              <div class="accordion-item mb-2" style="border-radius:14px; overflow:hidden; border:1px solid rgba(0,0,0,.08);">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                    Format file desain apa saja yang diterima?
                  </button>
                </h2>
                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body muted">
                    JPG, PNG, atau PDF. Disarankan resolusi tinggi agar hasil sablon lebih bagus.
                  </div>
                </div>
              </div>

              <div class="accordion-item" style="border-radius:14px; overflow:hidden; border:1px solid rgba(0,0,0,.08);">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                    Apakah bisa pemesanan banyak (bulk)?
                  </button>
                </h2>
                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                  <div class="accordion-body muted">
                    Bisa. Untuk pemesanan banyak, kamu bisa kontak kami lewat halaman <b>Contact</b> agar dapat penawaran harga.
                  </div>
                </div>
              </div>
            @endif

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

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
