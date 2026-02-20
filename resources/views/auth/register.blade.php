<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - DesainLoe</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .input-group .btn{
            border-radius: 10px;
        }
        :root{
            --primary: #8B6F5A;   
            --secondary: #8FAE9A; 
            --neutral-50: #F7F7F7;
            --neutral-100: #EFEFEF;
            --neutral-900: #111111;
            --muted: #8A8A8A;
            --danger: #DC3545;
        }

        body{
            background: var(--neutral-50);
            color: var(--neutral-900);
        }

        .auth-card{
            background: var(--neutral-100);
            border: 1px solid rgba(0,0,0,.08);
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,.06);
            padding: 28px;
            width: 100%;
            max-width: 520px;
        }

        .auth-title{
            font-weight: 700;
            letter-spacing: .2px;
        }

        .form-control{
            background: #D9D9D9;
            border: 1px solid rgba(0,0,0,.12);
            border-radius: 10px;
            padding: 12px 14px;
        }
        .form-control:focus{
            border-color: rgba(0,0,0,.45);
            box-shadow: 0 0 0 .2rem rgba(0,0,0,.08);
            background: #E3E3E3;
        }

        .btn-primary-custom{
            background: var(--neutral-900);
            border: 1px solid var(--neutral-900);
            color: #fff;
            border-radius: 12px;
            padding: 10px 14px;
            font-weight: 600;
        }
        .btn-primary-custom:hover{
            opacity: .92;
        }

        .link-muted{
            color: var(--muted);
            text-decoration: none;
        }
        .link-muted:hover{
            text-decoration: underline;
        }

        .is-invalid{
            border-color: var(--danger) !important;
        }
        .invalid-feedback{
            display: block;
        }
    </style>
</head>

<script>
function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);

    if (!input || !icon) return;

    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';

    icon.classList.toggle('bi-eye', !isPassword);
    icon.classList.toggle('bi-eye-slash', isPassword);
}
</script>


<body>
    <div class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
        <div class="auth-card">

            <div class="text-center mb-4">
                <img src="{{ asset('images/Logo_DL.png') }}" alt="DesainLoe Logo" style="height:48px;">
                <div class="auth-title h4 mb-0">Halaman Register</div>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger py-2">
                    <div class="small mb-1 fw-semibold">Terjadi kesalahan:</div>
                    <ul class="small mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="/register" class="mt-3">
                @csrf

                <div class="mb-3">
                    <label class="form-label small text-secondary">Email</label>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="Email@gmail.com"
                        required
                        autofocus
                    >
                    @error('email')
                        <div class="invalid-feedback small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small text-secondary">Your Fullname</label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="Your Fullname"
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback small">{{ $message }}</div>
                    @enderror
                </div>

<div class="mb-3">
    <label class="form-label small text-secondary">Password</label>

    <div class="input-group">
        <input
            id="password"
            type="password"
            name="password"
            class="form-control @error('password') is-invalid @enderror"
            placeholder="Password"
            required
        >
        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password', 'toggleIconPassword')">
            <i id="toggleIconPassword" class="bi bi-eye"></i>
        </button>
    </div>

    @error('password')
        <div class="invalid-feedback small">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label small text-secondary">Confirm Password</label>

    <div class="input-group">
        <input
            id="password_confirmation"
            type="password"
            name="password_confirmation"
            class="form-control"
            placeholder="Confirm Password"
            required
        >
        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('password_confirmation', 'toggleIconConfirm')">
            <i id="toggleIconConfirm" class="bi bi-eye"></i>
        </button>
    </div>
</div>

                <button type="submit" class="btn btn-primary-custom w-100">
                    Register
                </button>

                <div class="text-center mt-3 small">
                    <span class="text-secondary">Already have an account?</span>
                    <a href="/login" class="fw-semibold" style="color: var(--primary); text-decoration:none;">Sign in here</a>
                </div>
            </form>

        </div>
    </div>
</body>
</html>
