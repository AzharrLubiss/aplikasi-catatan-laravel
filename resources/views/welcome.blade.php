@extends('layouts.app')

@section('title', 'Halo Dunia')

@section('content')
<div class="text-center">
    <h2>Halo, Selamat Datang!</h2>
    <p class="lead">Silahkan Login Atau Register jika ingin mengakses</p>
    <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
    <a href="{{ route('register') }}" class="btn btn-success">Register</a>
</div>
@endsection
