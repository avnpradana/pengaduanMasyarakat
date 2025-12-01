<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Aplikasi Pengaduan</title>

    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="account-page">

<div class="main-wrapper">
    <div class="account-content">
        <div class="login-wrapper login-new">

            <div class="container">
                <div class="login-content user-login">
                    <form action="{{ route('register.store') }}" method="POST">
                        @csrf

                        <div class="login-userset">

                            <div class="login-userheading mb-4">
                                <h3 class="mb-1">Register</h3>
                                <h4 class="text-muted">Buat akun baru untuk melanjutkan.</h4>
                            </div>

                            @if ($errors->any())
                                <div class="alert alert-danger py-2">
                                    {{ $errors->first() }}
                                </div>
                            @endif

                            <div class="form-login mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <div class="form-addons">
                                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                                    <img src="{{ asset('assets/img/icons/user-icon.svg') }}" alt="img">
                                </div>
                                @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-login mb-3">
                                <label class="form-label">Email Address</label>
                                <div class="form-addons">
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                                    <img src="{{ asset('assets/img/icons/mail.svg') }}" alt="img">
                                </div>
                                @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-login mb-3">
                                <label>Password</label>
                                <div class="pass-group">
                                    <input type="password" name="password" class="pass-input" required>
                                    <span class="fas toggle-password fa-eye-slash"></span>
                                </div>
                                @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>

                            <div class="form-login mb-3">
                                <label>Confirm Password</label>
                                <div class="pass-group">
                                    <input type="password" name="password_confirmation" class="pass-input" required>
                                    <span class="fas toggle-password fa-eye-slash"></span>
                                </div>
                            </div>

                            <div class="form-login mt-4">
                                <button class="btn btn-login w-100" type="submit">Sign Up</button>
                            </div>

                            <div class="signinform mt-3 text-center">
                                <h4>
                                    Sudah punya akun?
                                    <a href="{{ route('login') }}" class="hover-a">Login di sini</a>
                                </h4>
                            </div>
                             <div class="form-setlogin or-text">
                                    <h4>OR</h4>
                                </div>
                                <div class="form-sociallink">
                                    <ul class="d-flex">
                                        <li>
                                            <a href="javascript:void(0);" class="facebook-logo">
                                                <img src="assets/img/icons/facebook-logo.svg" alt="Facebook">
                                            </a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);">
                                                <img src="assets/img/icons/google.png" alt="Google">
                                            </a>
                                        </li>
                                        <li>
                                            <a href="javascript:void(0);" class="apple-logo">
                                                <img src="assets/img/icons/apple-logo.svg" alt="Apple">
                                            </a>
                                        </li>
                                        
                                    </ul>
                                </div>

                        </div>
                    </form>

                </div>

                <div class="my-4 d-flex justify-content-center copyright-text">
                    <p>© {{ date('Y') }} Aplikasi Pengaduan. All rights reserved.</p>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>
