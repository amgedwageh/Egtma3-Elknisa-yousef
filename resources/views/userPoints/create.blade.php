@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-success text-white text-center py-3">
                    <h4 class="mb-0">إضافة نوع نقطة جديد</h4>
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
                            <button type="submit" class="btn btn-success px-4">إضافة</button>
                            <a href="{{ route('pointsType.index') }}" class="btn btn-secondary px-4">إلغاء</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
