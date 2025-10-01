@extends('layouts.app')
@section('title', 'إضافة نوع نقطة جديد')

@section('content')
@include('layouts.nav')
<div id="layoutSidenav">
    @include('layouts.side')
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">إضافة نوع نقطة جديد</h1>

                <ol class="breadcrumb mb-4">
                    <a href="{{ route('pointsType.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-return-left"></i> الرجوع للقائمة
                    </a>
                </ol>

                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="card shadow-sm border-0 rounded-3">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0 text-center">نموذج إضافة نوع نقطة</h5>
                            </div>
                            <div class="card-body">
                                @if(session('error'))
                                    <div class="alert alert-danger">{{ session('error') }}</div>
                                @endif

                                <form action="{{ route('pointsType.store') }}" method="POST">
                                    @csrf

                                    <div class="mb-3">
                                        <label for="nameAr" class="form-label">الاسم بالعربية</label>
                                        <input type="text" name="nameAr" id="nameAr" class="form-control" required>
                                    </div>

                                    <div class="mb-3">
                                        <label for="nameEn" class="form-label">الاسم بالإنجليزية</label>
                                        <input type="text" name="nameEn" id="nameEn" class="form-control" required>
                                    </div>

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-success px-4">
                                            <i class="bi bi-check-circle"></i> إضافة
                                        </button>
                                        <a href="{{ route('pointsType.index') }}" class="btn btn-secondary px-4">
                                            <i class="bi bi-x-circle"></i> إلغاء
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </main>

        <footer class="py-4 bg-light mt-auto">
            <div class="container-fluid px-4">
                <div class="d-flex align-items-center justify-content-between small">
                    <div class="text-muted">Copyright &copy; Egtma3 - 2025</div>
                    <div>
                        <a href="/not_found">Privacy Policy</a>
                        &middot;
                        <a href="/not_found">Terms &amp; Conditions</a>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</div>
@endsection
