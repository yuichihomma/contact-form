@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/thanks.css') }}">
@endsection

@section('content')
<div class="thanks__content">
    <div class="thanks__background">
        Thank you
    </div>
    <p class="thanks__message">お問い合せありがとうございました</p>
    <div class="thanks__button">
        <a href="/" class="thanks__home-btn">HOME</a>
    </div>
</div>

@endsection