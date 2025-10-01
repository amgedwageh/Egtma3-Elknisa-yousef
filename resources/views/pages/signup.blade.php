<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>تسجيل مستخدم</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        body {
            background: linear-gradient(to right, #74ebd5, #acb6e5);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            border: none;
            border-radius: 1rem;
        }
        .form-floating > label {
            right: 1rem;
            left: auto;
        }
        .form-floating > .form-control {
            padding-right: 1.5rem;
        }
        .form-check-label {
            margin-right: 0.5rem;
        }
        .form-check-inline {
            margin-left: 1rem;
        }
        .btn-primary {
            background-color: #007bff;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0056b3;
        }
        .text-center .fa-user-plus {
            color: #007bff;
            margin-left: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="card shadow-lg">
                    <div class="card-header bg-white text-center">
                        <h3 class="my-3">
                            <i class="fas fa-user-plus"></i> إضافة مستخدم
                        </h3>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form action="{{ route('external.register') }}" method="POST">
                            @csrf
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input name="phoneNumber" type="text" class="form-control" id="phoneNumber" placeholder="رقم التليفون">
                                        <label for="phoneNumber"><i class="fas fa-phone"></i> رقم التليفون</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input name="password" type="password" class="form-control" id="password" placeholder="الرقم السري">
                                        <label for="password"><i class="fas fa-lock"></i> الرقم السري</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-floating mb-3">
                                <input name="fullName" type="text" class="form-control" id="fullName" placeholder="الاسم بالكامل">
                                <label for="fullName"><i class="fas fa-user"></i> الاسم بالكامل</label>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input name="email" type="email" class="form-control" id="email" placeholder="البريد الإلكتروني">
                                        <label for="email"><i class="fas fa-envelope"></i> البريد الإلكتروني</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input name="address" type="text" class="form-control" id="address" placeholder="العنوان">
                                        <label for="address"><i class="fas fa-map-marker-alt"></i> العنوان</label>
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6 d-flex align-items-center">
                                    <label class="me-3 mb-0 fw-bold"><i class="fas fa-venus-mars"></i> النوع:</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" id="male" value="male">
                                        <label class="form-check-label" for="male">ذكر</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" id="female" value="female">
                                        <label class="form-check-label" for="female">أنثى</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="date" class="form-control" name="birthDate" id="birthDate" placeholder="تاريخ الميلاد" required value="{{ old('birthDate') }}">
                                        <label for="birthDate"><i class="fas fa-calendar-alt"></i> تاريخ الميلاد</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-floating mb-4">
                                <select name="role" class="form-select" id="role">
                                    <option value="servant">خادم</option>
                                    <option value="attendee">مخدوم</option>
                                </select>
                                <label for="role"><i class="fas fa-user-tag"></i> الدور</label>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-check-circle"></i> تسجيل</button>
                            </div>
                        </form>
                    </div>
                    <div class="card-footer text-center bg-white">
                        <small><a href="/login" class="text-decoration-none">هل لديك حساب؟ <strong>دخول</strong></a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap & Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>
