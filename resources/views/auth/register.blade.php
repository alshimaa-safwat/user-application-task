@extends('layouts.app')

@section('title', 'إنشاء حساب جديد')

@section('content')
<div class="container mt-5" style="max-width: 400px;">
    <h2 class="text-center mb-4">إنشاء حساب جديد</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ url('register') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">الاسم</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">كلمة المرور</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">تأكيد كلمة المرور</label>
            <input type="password" name="password_confirmation" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success w-100">تسجيل</button>
    </form>

    <p class="mt-3 text-center">
        لديك حساب بالفعل؟ 
        <a href="{{ route('login') }}">تسجيل الدخول</a>
    </p>
</div>

@endsection
