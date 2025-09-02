<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register Virtual Tour PT Dahana</title>

    {{-- Bootstrap --}}
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="icon" href="{{ asset('img/DahanaIcon.png') }}">

    {{-- Fonts --}}
    <link href="//fonts.googleapis.com/css?family=Fahkwang:400,500,600,700" rel="stylesheet">
    <link href="//fonts.googleapis.com/css?family=Open+Sans:400,600" rel="stylesheet">
    <link href="{{ asset('css/font-awesome.min.css') }}" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vendor.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">

<style>
.btn-google {
    background-color: #ffffff; /* putih */
    color: #000; /* teks hitam supaya terlihat */
    border: 2px solid #000; /* garis pinggir hitam */
    border-radius: 10px; /* biar tetap membulat */
}

.btn-google:hover {
    background-color: #357ae8; /* biru Google */
    color: #fff; /* teks putih saat hover */
    border: 2px solid #000; /* garis tetap hitam */
}


    body, html { 
        height: 100%; 
        margin: 0; 
        font-family: 'Open Sans', sans-serif; 
    }

    .register-background {
        background-color: #ffffff; 
        background-size: cover;
        height: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .register-box {
        background-color: #ffffff; 
        padding: 50px;
        border-radius: 20px;
        text-align: center;
        color: #fff;
        width: 100%;
        max-width: 450px;
        box-shadow: 0 0 5px rgba(0,0,0,0.5);
    }

    .register-box h1 {
        margin-bottom: 40px;
        font-size: 2.5rem;
        font-weight: 700;
        color: #000000;
 
    }

    /* Kotak input diperbesar dan placeholder font diperbesar */
    .register-box input {
        margin-bottom: 20px;
        padding: 14px;
        font-size: 1.4rem; /* font placeholder diperbesar */
        border-radius: 12px;
        width: 100%;
        box-sizing: border-box;
    }

    /* Tombol register diperbesar */
    .register-box button {
        padding: 14px;
        font-size: 1.3rem;
        border-radius: 10px;
    }

   /* Divider di tengah dengan garis di kiri dan kanan */
/* Divider tetap seperti sebelumnya */
.divider {
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 15px 0; /* jarak dari tombol atas dan bawah */
}

.divider::before,
.divider::after {
    content: "";
    flex: 1;
    height: 1px;
    background-color: #000;
}

.divider span {
    padding: 0 15px;
    font-size: 1.3rem;
    color: #000;
    font-weight: 600;
}

/* Tambahkan jarak atas tombol Google */
.register-box a.btn-google {
    margin-top: 10px; /* sesuaikan jarak ke atas */


        padding: 18px;
        font-size: 1.3rem;
        border-radius: 10px;
    }

    /* Teks daftar akun diperbesar */
  .register-box p {
    font-size: 1.1rem;
    margin-top: 20px;
    color: #000; /* teks hitam */
}


    .register-box a.text-warning {
        font-weight: 600;
        font-size: 1.1rem;
    }
</style>


</head>
<body>

<div class="register-background">
    <div class="register-box">
        <h1>Register Virtual Tour PT Dahana</h1>

        {{-- Form register Email/Password --}}
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" required>

            <input type="email" name="email" class="form-control" placeholder="Email" required>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Konfirmasi Password" required>
            <button type="submit" class="btn btn-primary btn-lg w-100">Register</button>
        </form>

        {{-- Divider --}}
        <div class="divider"><span>Atau</span></div>

        {{-- register with Google --}}
        <a href="{{ route('google.login') }}" class="btn btn-google btn-lg w-100 mb-2">
    <i class="fa fa-google"></i> Login dengan Google
</a>


        {{-- Register --}}
        <a href="{{ route('login.form') }}" class="text-warning">Login disini</a>

    </div>
</div>

</body>
</html>
