@extends('layouts.app')
@section('title', 'Home Page')
@section('content')

@include('layouts.nav')
<div id="layoutSidenav">
    @include('layouts.side')
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">الرئيسية</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">المستخدمين</li>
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
                                    <th scope="col" class="arabic-text" >إسم المستخدم</th>
                                    <th scope="col"  class="arabic-text">البريد الإلكترونى</th>
                                    <th scope="col"  class="arabic-text">الإسم بالكامل</th>
                                    <th scope="col" class="arabic-text">العنوان</th>
                                    <th scope="col" class="arabic-text" >رقم التليفون</th>
                                    <th scope="col"  class="arabic-text">النوع</th>
                                    <th scope="col" class="arabic-text">تفاصيل</th>

                                        </tr>
                                    </thead>
                                    <tbody>
                                @if(isset($error))
                                    <p style="color: red;">{{ $error }}</p>
                                @elseif($data )
                                @foreach ($data as $item)
                                    <tr>
                                    <td><input class="form-check-input" type="checkbox">   </td>
                                    <td>{{$item['userName']}}</td>
                                    <td>{{$item['email']}}</td>
                                    <td>{{$item['fullName']}}</td>
                                    <td>{{$item['address']}}</td>
                                    <td>{{$item['phoneNumber']}}</td>
                                    <td>{{ $item['gender'] == 0 ? 'أنثى' : 'ذكر' }}</td>
                                    <td><a class="btn btn-sm btn-primary arabic-text " href="">تفاصيل</a></td>
                                </tr>
                                @endforeach
                                @else
                                    <p>No data available.</p>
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
