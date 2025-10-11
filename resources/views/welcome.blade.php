@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
    <div class="container text-center">
        <div class="card shadow p-5">
            <h1 class="mb-4">مرحباً بك في نظام التقديم</h1>

            @auth
                <p class="text-success">مرحباً {{ Auth::user()->name }} 👋</p>
                <div>
                <a href="{{ route('application.create') }}" class="btn btn-primary btn-lg">
                    ابدأ التقديم الآن
                </a>
                </div>
               
                <form action="{{ route('logout') }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">تسجيل الخروج</button>
                </form>
            @else
                <p class="text-muted mb-4">قم بتسجيل الدخول لبدء عملية التقديم</p>
                <a href="{{ route('login') }}" class="btn btn-success btn-lg">تسجيل الدخول</a>
            @endauth
        </div>
    </div>
@endsection