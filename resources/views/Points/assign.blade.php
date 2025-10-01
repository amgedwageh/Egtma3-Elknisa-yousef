@extends('layouts.app')
@section('title', 'إضافة نقاط للمستخدم')

@section('content')
@include('layouts.nav')

<div id="layoutSidenav">
    @include('layouts.side')

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">إضافة نقاط للمستخدم</h1>

                <ol class="breadcrumb mb-4">
                    <a href="/" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left-circle"></i> الرجوع
                    </a>
                </ol>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="row">
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">نموذج إضافة النقاط</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('points.assign.store') }}" method="POST">
                                    @csrf

                                    <div class="mb-3">
                                        <label for="user_id" class="form-label">اختر المستخدم</label>
                                        <select name="user_id" id="user_id" class="form-select" required>
                                            <option value="">-- اختر --</option>
                                            @foreach($users['values'] as $user)
                                                <option value="{{ $user['id'] }}">{{ $user['fullName'] ?? $user['email']  }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="point_type_id" class="form-label">اختر نوع النقطة</label>
                                        <select name="point_type_id" id="point_type_id" class="form-select" required>
                                            <option value="">-- اختر --</option>
                                            @foreach($pointTypes as $type)
                                                <option value="{{ $type['id'] }}">{{ $type['nameAr'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label for="points" class="form-label">عدد النقاط</label>
                                        <input type="number" name="points" id="points" class="form-control" min="1" required>
                                    </div>

                                    <div class="text-center">
                                        <button type="submit" class="btn btn-success px-4">
                                            <i class="bi bi-plus-circle"></i> إضافة النقاط
                                        </button>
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
