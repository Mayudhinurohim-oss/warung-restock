```blade
@extends('layouts.guest')

@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>
    .login-page{
        min-height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
        background-image:url("{{ asset('image/background.jpeg') }}");
        background-size:cover;
        background-position:center;
        position:relative;
    }

    .login-page::before{
        content:"";
        position:absolute;
        inset:0;
        background:linear-gradient(135deg,rgba(7,15,35,.86),rgba(10,44,86,.64)),rgba(0,0,0,.45);
    }

    .login-card{
        position:relative;
        z-index:2;
        width:100%;
        max-width:430px;
        padding:34px 30px;
        color:#fff;
        border-radius:20px;
        background:rgba(255,255,255,.16);
        border:1px solid rgba(255,255,255,.25);
        backdrop-filter:blur(18px);
    }

    .shop-icon{
        width:76px;
        height:76px;
        border-radius:20px;
        display:flex;
        justify-content:center;
        align-items:center;
        margin:auto;
        margin-bottom:15px;
        font-size:40px;
        background:rgba(255,255,255,.18);
    }

    .form-control{
        height:50px;
    }

    .btn-login{
        height:50px;
        border-radius:16px;
        font-weight:600;
    }

    .back-login{
        color:#fff;
        text-decoration:none;
    }

    .back-login:hover{
        text-decoration:underline;
    }
</style>

<div class="login-page">

    <div class="login-card">

        <div class="text-center mb-4">

            <div class="shop-icon">
                <i class="bi bi-key-fill"></i>
            </div>

            <h2>Lupa Password</h2>

            <p class="text-white-50 mb-0">
                Masukkan email akun Anda untuk menerima link reset password.
            </p>

        </div>

        <x-auth-session-status
            class="mb-3 text-success"
            :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}">

            @csrf

            <div class="mb-4">

                <label class="form-label">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    placeholder="nama@gmail.com"
                    value="{{ old('email') }}"
                    required
                    autofocus>

                @error('email')
                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <button class="btn btn-primary btn-login w-100">

                <i class="bi bi-envelope me-2"></i>

                Kirim Link Reset Password

            </button>

        </form>

        <div class="text-center mt-4">

            <a href="{{ route('login') }}" class="back-login">

                <i class="bi bi-arrow-left"></i>

                Kembali ke Login

            </a>

        </div>

    </div>

</div>

@endsection
```