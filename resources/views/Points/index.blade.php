@extends('layouts.app')
@section('title', 'عرض نقاط المستخدم')

@section('content')
@include('layouts.nav')

<div id="layoutSidenav">
    @include('layouts.side')

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">عرض نقاط المستخدم</h1>

                <ol class="breadcrumb mb-4">
                    <a href="{{ route('home') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left-circle"></i> الرجوع للقائمة
                    </a>
                </ol>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">اختر مستخدم لعرض نقاطه</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('Points.show') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="userId" class="form-label">اختر مستخدم</label>
                                        <select name="userId" id="userId" class="form-select" required>
                                            <option value="">-- اختر --</option>
                                            @foreach($users['values'] as $user)
                                                <option value="{{ $user['id'] }}">
                                                    {{ $user['fullName'] ?? $user['email'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-success px-4">
                                            <i class="bi bi-eye"></i> عرض النقاط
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
