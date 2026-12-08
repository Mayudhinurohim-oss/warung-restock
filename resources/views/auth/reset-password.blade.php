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
    border:1px solid rgba(255,255,255,.24);
    backdrop-filter:blur(18px);
    -webkit-backdrop-filter:blur(18px);
}

.shop-icon{
    width:76px;
    height:76px;
    display:flex;
    justify-content:center;
    align-items:center;
    margin:0 auto 18px;
    border-radius:20px;
    font-size:40px;
    background:rgba(255,255,255,.18);
}

.form-label{
    color:#fff;
    font-weight:600;
}

.input-group-text{
    background:#fff;
    border:0;
}

.form-control{
    height:50px;
    border:0;
}

.form-control:focus{
    box-shadow:none;
}

.toggle-password{
    background: rgba(255,255,255,.94);
    border: 0;
    border-radius: 0 16px 16px 0;
    color: #6c757d;
    padding: 0 16px;
}

.toggle-password:hover,
.toggle-password:focus,
.toggle-password:active{
    background: rgba(255,255,255,.94) !important;
    color: #6c757d !important;
    border: 0 !important;
    box-shadow: none !important;
}

.toggle-password i{
    font-size: 18px;
}

.btn-login{
    height:50px;
    border-radius:16px;
    font-weight:700;
}

.back-login{
    color:#fff;
    text-decoration:none;
}

.back-login:hover{
    color:#fff;
    text-decoration:underline;
}
</style>

<div class="login-page">

    <div class="login-card">

        <div class="text-center mb-4">

            <div class="shop-icon">
                <i class="bi bi-shield-lock-fill"></i>
            </div>

            <h2>Reset Password</h2>

            <p class="text-white-50 mb-0">
                Masukkan password baru untuk akun Anda.
            </p>

        </div>

        <form method="POST" action="{{ route('password.store') }}">

            @csrf

            <input
                type="hidden"
                name="token"
                value="{{ $request->route('token') }}">

            <div class="mb-3">

                <label class="form-label">
                    Email
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-envelope"></i>
                    </span>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email', $request->email) }}"
                        class="form-control @error('email') is-invalid @enderror"
                        readonly
                        required>

                </div>

                @error('email')
                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Password Baru
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>

                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Masukkan password baru"
                        required>

                    <button
                        type="button"
                        class="btn toggle-password"
                        onclick="togglePassword('password', this)">

                        <i class="bi bi-eye"></i>

                    </button>

                </div>

                @error('password')
                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Konfirmasi Password
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-lock-fill"></i>
                    </span>

                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        class="form-control @error('password_confirmation') is-invalid @enderror"
                        placeholder="Ulangi password baru"
                        required>

                    <button
                        type="button"
                        class="btn toggle-password"
                        onclick="togglePassword('password_confirmation', this)">

                        <i class="bi bi-eye"></i>

                    </button>

                </div>

                @error('password_confirmation')
                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>
                @enderror

            </div>

            <button type="submit" class="btn btn-primary btn-login w-100">

                <i class="bi bi-arrow-repeat me-2"></i>

                Reset Password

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

<script>
function togglePassword(id, button){

    const input = document.getElementById(id);
    const icon = button.querySelector("i");

    if(input.type === "password"){
        input.type = "text";
        icon.className = "bi bi-eye-slash";
    }else{
        input.type = "password";
        icon.className = "bi bi-eye";
    }

}
</script>

@endsection
```