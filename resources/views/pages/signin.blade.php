<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>تسجيل الدخول</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        body {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        .form-floating > label {
            right: 1rem;
            left: auto;
        }
        .form-floating > .form-control {
            padding-right: 2.5rem;
        }
        .input-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
        }
        .form-group {
            position: relative;
        }
        .btn-primary {
            background-color: #2575fc;
            border: none;
        }
        .btn-primary:hover {
            background-color: #1e63d0;
        }
        .card-header {
            background-color: transparent;
        }
        .card-footer {
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card p-4">
                    <div class="card-header text-center">
                        <h3 class="mb-3"><i class="fas fa-sign-in-alt me-2 text-primary"></i>تسجيل الدخول</h3>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="card-body">
                        <form action="{{ route('external.login') }}" method="POST">
                            @csrf
                            <div class="form-group form-floating mb-3">
                                <input name="phoneNumber" type="text" class="form-control" id="phoneNumber" placeholder="01000000000">
                                <label for="phoneNumber">رقم التليفون</label>
                                <i class="fas fa-phone input-icon"></i>
                            </div>

                            <div class="form-group form-floating mb-3">
                                <input name="password" type="password" class="form-control" id="password" placeholder="••••••••">
                                <label for="password">الرقم السري</label>
                                <i class="fas fa-lock input-icon"></i>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" id="rememberPassword" type="checkbox" />
                                <label class="form-check-label" for="rememberPassword">تذكر كلمة المرور</label>
                            </div>

                            <div class="d-flex justify-content-between align-items-center">
                                <a class="small text-decoration-none" href="password.html">نسيت كلمة المرور؟</a>
                                <button type="submit" class="btn btn-primary">دخول</button>
                            </div>
                        </form>
                    </div>

                    <div class="card-footer text-center">
                        <small><a href="/register" class="text-decoration-none">تسجيل حساب جديد</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>
