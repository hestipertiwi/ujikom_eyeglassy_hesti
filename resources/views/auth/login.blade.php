<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>Login Aplikasi</title>

    <!-- AdminLTE + FontAwesome via CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@5.15.4/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('assets/css/adminlte.min.css') }}">
    <!-- Google Font -->
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" />
    <style>
    body.login-page {
        background: linear-gradient(135deg, #ffffff, #3498db);
    }

    .login-box .login-logo b {
        color: #3498db;
        font-size: 30px;
        text-shadow: 1px 1px 3px rgba(0,0,0,0.15);
    }

    .login-card-body {
        border-radius: 12px;
        box-shadow: 0 8px 18px rgba(0,0,0,0.15);
        background: #ffffff;
    }

    .btn-primary {
        background-color: #3498db !important;
        border-color: #2980b9 !important;
    }

    .btn-primary:hover {
        background-color: #2980b9 !important;
        border-color: #1f6391 !important;
        transform: scale(1.03);
        transition: 0.2s;
    }

    .form-control:focus {
        border-color: #3498db !important;
        box-shadow: 0 0 6px rgba(52,152,219,0.5) !important;
    }

    .input-group-text {
        background-color: #3498db;
        color: white;
        border: none;
    }

    .login-box-msg {
        color: #3498db;
        font-weight: bold;
    }

    .icheck-primary > input:checked + label::before {
        background-color: #3498db !important;
        border-color: #2980b9 !important;
    }
</style>


</head>

<body class="hold-transition login-page">

<div class="login-box">
    <div class="login-logo">
        <h2><b>Login Aplikasi</b></h2>
    </div>

    <div class="card">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Silahkan Login</p>

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <!-- EMAIL -->
                <div class="input-group mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-envelope"></span></div>
                    </div>
                </div>

                <!-- PASSWORD -->
                <div class="input-group mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                    <div class="input-group-append">
                        <div class="input-group-text"><span class="fas fa-lock"></span></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-8">
                        <div class="icheck-primary">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember"> Remember Me </label>
                        </div>
                    </div>

                    <div class="col-4">
                        <button type="submit" class="btn btn-primary btn-block">Login</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>

<!-- JS AdminLTE via CDN -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>
