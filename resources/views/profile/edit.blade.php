@extends('layouts.app')

@section('title', 'Profile')

@section('content')
<div class="card shadow-sm">
    @if(session('succes'))
        <div class="alert alert-success m-3">{{ session('succes') }}</div>
    @endif
    
    <div class="card-header fw-bold">Edit Profile</div>
    
    <div class="card-body">
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="nama" class="form-label">Nama</label>
                <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $user->name)}}">
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}">
            </div>

            <div class="mt-4">
                <button type="reset" class="btn btn-secondary px-4">Batal</button>
                <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
            </div>
        </form>
        </div>
    </div>
</div>
@endsection