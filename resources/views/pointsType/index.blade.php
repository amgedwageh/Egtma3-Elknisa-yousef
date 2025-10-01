@extends('layouts.app')
@section('title', 'Home Page')
@section('content')

@include('layouts.nav')
<div id="layoutSidenav">
    @include('layouts.side')
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">قائمة النقاط</h1>
                        <ol class="breadcrumb mb-4">
                            <a href="{{ route('pointsType.create') }}" class="btn btn-light btn-sm">
                                            <i class="bi bi-plus-circle"></i> إضافة جديد
                            </a>
                        </ol>

                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                الجميع
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                                    <th scope="col"><input class="form-check-input" type="checkbox"></th>
                                                    <th>#</th>
                                                    <th>الاسم بالعربية</th>
                                                    <th>الاسم بالإنجليزية</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                            @foreach($pointsTypes as $point)
                                                    <tr>
                                                        <td><input class="form-check-input" type="checkbox">   </td>
                                                        <td>{{ $point['id'] }}</td>
                                                        <td>{{ $point['nameAr'] }}</td>
                                                        <td>{{ $point['nameEn'] }}</td>
                                                    </tr>
                                                @endforeach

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
