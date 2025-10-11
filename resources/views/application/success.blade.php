@extends('layouts.app')

@section('title', 'تم ارسال الطلب بنجاح')

@section('content')
    <h2>🎉 تم إرسال الطلب بنجاح</h2>
    <p>شكرًا لتواصلك معنا!</p>
    <a href="{{ url('/') }}" class="btn btn-primary mt-3">العودة للرئيسية</a>
@endsection
