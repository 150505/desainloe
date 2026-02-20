<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Admin - DesainLoe')</title>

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

    .nav-wrap{ background:#fff; border-bottom:1px solid rgba(0,0,0,.08); }
    .brand{ font-weight:800; letter-spacing:.2px; color:var(--primary); text-decoration:none; }
    .nav-pill{ border:1px solid rgba(0,0,0,.12); border-radius:999px; padding:6px 12px; font-size:14px; color:var(--neutral-900); text-decoration:none; background:#fff; }
    .nav-pill:hover{ background: var(--neutral-100); }

    .btn-primary-custom{ background:var(--neutral-900); border:1px solid var(--neutral-900); color:#fff; border-radius:12px; padding:10px 14px; font-weight:600; }
    .btn-primary-custom:hover{ opacity:.92; }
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

    .thumb{
      width: 84px;
      height: 84px;
      border-radius: 14px;
      background:#D9D9D9;
      border:1px solid rgba(0,0,0,.08);
      overflow:hidden;
      display:flex;
      align-items:center;
      justify-content:center;
      color: rgba(0,0,0,.35);
      flex: 0 0 auto;
    }
    .thumb img{ width:100%; height:100%; object-fit:cover; display:block; }
  </style>
</head>

<body class="d-flex flex-column min-vh-100">

  @include('admin.partials.navbar')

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

    @yield('content')
  </main>

  @include('admin.partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  @yield('scripts')
</body>
</html>
