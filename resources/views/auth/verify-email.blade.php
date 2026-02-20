<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Email - DesainLoe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root{
            --neutral-50:#F7F7F7;
            --neutral-100:#EFEFEF;
            --neutral-900:#111111;
            --muted:#8A8A8A;
        }
        body{ background:var(--neutral-50); color:var(--neutral-900); }
        .card-soft{
            background:var(--neutral-100);
            border:1px solid rgba(0,0,0,.08);
            border-radius:16px;
            box-shadow:0 10px 25px rgba(0,0,0,.06);
        }
        .btn-primary-custom{
            background:var(--neutral-900);
            border:1px solid var(--neutral-900);
            color:#fff;
            border-radius:12px;
            padding:10px 14px;
            font-weight:600;
        }
        .btn-outline-custom{
            background:transparent;
            border:1px solid rgba(0,0,0,.35);
            color:var(--neutral-900);
            border-radius:12px;
            padding:10px 14px;
            font-weight:600;
        }
        .muted{ color:var(--muted); }
    </style>
</head>

<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-6">

            <div class="card-soft p-4 p-md-5">
                <h2 class="mb-2" style="font-weight:800;">Verifikasi Email</h2>

                @if (session('message'))
                    <div class="alert alert-success">{{ session('message') }}</div>
                @endif

                <p class="muted mb-4">
                    Silakan cek email kamu dan klik link verifikasi.
                    Kalau belum masuk, klik tombol “Kirim ulang”.
                </p>

                <div class="d-grid gap-2">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button class="btn btn-primary-custom w-100" type="submit">
                            Kirim ulang link verifikasi
                        </button>
                    </form>

                    @if(auth()->user()?->hasVerifiedEmail())
                        <a
                            class="btn btn-outline-custom w-100"
                            href="{{ redirect()->intended(route('dashboard'))->getTargetUrl() }}"
                        >
                            Lanjutkan
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button class="btn btn-outline-custom w-100" type="submit">
                            Logout
                        </button>
                    </form>
                </div>

                <div class="muted small mt-3">
                    Catatan: Setelah email terverifikasi, tombol “Lanjutkan” akan muncul.
                </div>
            </div>

        </div>
    </div>
</div>
</body>
</html>
