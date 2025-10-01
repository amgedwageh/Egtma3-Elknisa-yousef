@extends('layouts.app')
@section('title', 'نقاط المستخدم')

@section('content')
@include('layouts.nav')

<div id="layoutSidenav">
    @include('layouts.side')

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">نقاط المستخدم</h1>

                <ol class="breadcrumb mb-4">
                    <a href="{{ route('Points.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left-circle"></i> الرجوع للقائمة
                    </a>
                </ol>

                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">تفاصيل النقاط</h5>
                        <span class="badge bg-light text-dark fs-6">
                            إجمالي النقاط: {{ $points['totalPoints'] ?? 0 }}
                        </span>
                    </div>

                    <div class="card-body p-0">
                        <table class="table table-striped mb-0 text-center align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>نوع النقطة (عربي)</th>
                                    <th>نوع النقطة (إنجليزي)</th>
                                    <th>إجمالي النقاط</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(!empty($points['details']))
                                    @foreach($points['details'] as $detail)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $detail['pointTypeAr'] ?? '---' }}</td>
                                            <td>{{ $detail['pointType'] ?? '---' }}</td>
                                            <td>{{ $detail['totalPoints'] ?? 0 }}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="4" class="text-muted">لا توجد تفاصيل للنقاط</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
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
