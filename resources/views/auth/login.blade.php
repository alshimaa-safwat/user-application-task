@extends('layouts.app')

@section('title', 'تسجيل الدخول')

@section('content')

<div class="container mt-5" style="max-width: 400px;">
    <h2 class="text-center mb-4">تسجيل الدخول</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ url('login') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">كلمة المرور</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">تسجيل الدخول</button>
    </form>

    <p class="mt-3 text-center">
        ليس لديك حساب؟ 
        <a href="{{ route('register') }}">إنشاء حساب جديد</a>
    </p>
</div>

@endsection
