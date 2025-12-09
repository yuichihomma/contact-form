@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endsection

@section('header-right')
    <a href="{{ route('register') }}" class="header-right-link">register</a>
@endsection

@section('content')

<div class="auth-container">

    <h1 class="auth-title">Login</h1>
    <div class="auth-card">
        <form method="POST" action="{{ route('login.execute') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">メールアドレス</label>
                <input type="email" name="email" class="form-input" placeholder="test@example.com" value="{{ old('email') }}">
                @error('email')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">パスワード</label>
                <input type="password" name="password" class="form-input" placeholder="例: coachtech06">
                @error('password')
                <p class="error">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="form-button">ログイン</button>
        </form>
    </div>
</div>
@endsection