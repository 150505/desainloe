<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Verifikasi OTP</title>
</head>

<body style="font-family: Arial, Helvetica, sans-serif; background:#f5f5f5; padding:40px;">

    <div style="max-width:600px; margin:auto; background:white; border-radius:10px; padding:30px;">

        <h2 style="color:#333;">
            Halo, {{ $name }}
        </h2>

        <p>
            Terima kasih telah mendaftar di <strong>DesainLoe</strong>.
        </p>

        <p>
            Gunakan kode OTP berikut untuk memverifikasi akun Anda.
        </p>

        <div style="
            text-align:center;
            margin:30px 0;
            font-size:36px;
            font-weight:bold;
            letter-spacing:8px;
            color:#0d6efd;
        ">
            {{ $otp }}
        </div>

        <p>
            OTP ini berlaku selama <strong>10 menit</strong>.
        </p>

        <p>
            Jangan bagikan kode OTP kepada siapa pun.
        </p>

        <hr>

        <small style="color:#888;">
            Email ini dikirim secara otomatis oleh sistem DesainLoe.
        </small>

    </div>

</body>

</html>