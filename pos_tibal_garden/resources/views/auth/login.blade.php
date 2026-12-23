<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Login - POS Tibal Garden Café</title>
    <link href="{{ asset('assets/css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>
<body class="bg-gradient-primary">
<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-xl-5 col-lg-6 col-md-8">
            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-5">
                    <div class="text-center">
                        <h1 class="h4 text-gray-900 mb-2">Tibal Garden Café</h1>
                        <p class="mb-4 small text-muted">Silakan login sebagai Admin atau Kasir</p>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    <form class="user" action="/login/proses" method="POST">
                        @csrf
                        <div class="form-group">
                            <input type="text" name="username" class="form-control form-control-user" placeholder="Username (admin / kasir)" required>
                        </div>
                        <div class="form-group">
                            <input type="password" name="password" class="form-control form-control-user" placeholder="Password (123)" required>
                        </div>
                        <button type="submit" class="btn btn-primary btn-user btn-block">Masuk ke Sistem</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>