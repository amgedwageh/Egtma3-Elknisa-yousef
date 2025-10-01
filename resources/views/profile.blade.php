 @extends('layouts.app')
@section('title', 'عرض نقاط المستخدم')

@section('content')
@include('layouts.nav')

<div id="layoutSidenav">
    @include('layouts.side')

    <div id="layoutSidenav_content">
        <main>



            <div class="container mt-5">
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="card shadow-lg border-0 rounded-3">
                            <div class="card-header bg-primary text-white text-center py-3 rounded-top">
                                <h4 class="mb-0">الملف الشخصي</h4>
                            </div>
                            <div class="card-body">
                                <div class="text-center mb-4">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user['name'] ?? 'User') }}&background=random&color=fff&size=120"
                                        class="rounded-circle shadow-sm" alt="User Avatar">
                                    <h5 class="mt-3">{{ $user['fullName'] ?? '---' }}</h5>
                                    <p class="text-muted mb-0">{{ $user['email'] ?? '---' }}</p>
                                </div>

                                <hr>

                                <div class="mb-3">
                                    <label class="form-label fw-bold"><i class="bi bi-person"></i> الاسم</label>
                                    <p class="form-control-plaintext">{{ $user['fullName'] ?? '---' }}</p>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold"><i class="bi bi-envelope"></i> البريد الإلكتروني</label>
                                    <p class="form-control-plaintext">{{ $user['email'] ?? '---' }}</p>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold"><i class="bi bi-telephone"></i> الهاتف</label>
                                    <p class="form-control-plaintext">{{ $user['phoneNumber'] ?? '---' }}</p>
                                </div>
                            </div>
                            <!--<div class="card-footer text-center bg-light">
                                <a href="" class="btn btn-outline-primary px-4">تعديل</a>
                            </div>-->
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection
