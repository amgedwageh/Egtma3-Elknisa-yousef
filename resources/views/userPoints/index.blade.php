@extends('layouts.app')
@section('title', 'أنواع النقاط')

@section('content')
@include('layouts.nav')

<div id="layoutSidenav">
    @include('layouts.side')

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">نقاطي</h1>

                <ol class="breadcrumb mb-4">
                    <a href="{{ route('pointsType.index') }}" class="btn btn-secondary btn-sm">
                        <i class="bi bi-arrow-left-circle"></i> الرجوع للقائمة
                    </a>
                </ol>

                <div class="row">
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">إجمالي النقاط</h5>
                            </div>
                            <div class="card-body p-0">
                                <table class="table table-striped mb-0 text-center align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>#</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $user['totalPoints'] }}</td>
                                        </tr>
                                    </tbody>
                                </table>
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
