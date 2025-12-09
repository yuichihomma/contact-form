@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endsection

@section('header-right')
    <a href="{{ route('login') }}" class="header-right-link">login</a>
@endsection

@section('content')
<div class="auth-container">
    <h1 class="auth-title">Register</h1>

    <div class="auth-card">
        <form action="{{ route('admin.user.store' )}}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">お名前</label>
                <input type="text" name="name" class="form-input" placeholder="例：山田 太郎">
                @error('name')
                <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">メールアドレス</label>
                <input type="email" name="email" class="form-input" placeholder="例: test@example.com">
                @error('email')
                <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">パスワード</label>
                <input type="password" name="password" class="form-input" placeholder="例: coachtech06">
                @error('password')
                <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="form-button">登録</button>
        </form>
    </div>
</div>
@endsection