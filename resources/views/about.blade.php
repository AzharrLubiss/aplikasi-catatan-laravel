@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<div class="card">
    <div class="card-header">{{$judul_halaman}}</div>
    <div class="card-body">
        <p>Ini adalah halaman tentang kami</p>
        <p>{{$deskripsi}}</p>
        <a href="/" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection
