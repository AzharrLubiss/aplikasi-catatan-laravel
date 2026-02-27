@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<div class="card">
    <div class="card-header">Kontak Kami</div>
    <div class="card-body">
        <p>Ini adalah Informasi kontak kami</p>
        <p>Telepon: {{$kontak['telepon']}}</p>
        <p>Email: {{$kontak['email']}}</p>
        <a href="/" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection
