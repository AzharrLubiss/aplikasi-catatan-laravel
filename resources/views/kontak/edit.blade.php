@extends('layouts.app')

@section('title', 'Edit Kontak')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="card">
            <div class="card-header">Edit Kontak</div>
            <div class="card-body">
                <form method="POST" action="{{ route('kontakk.update', $kontak->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $kontak->nama) }}">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="text" name="email" id="email" class="form-control" value="{{ old('email', $kontak->email) }}">    
                    </div>
                    <div class="mb-3">
                        <label for="pesan" class="form-label">Pesan</label>
                        <textarea name="pesan" id="pesan" class="form-control" rows="5" >{{ old('isi', $kontak->pesan) }}</textarea>  
                    </div>
                    <div class="mb-3">
                        <label for="lampiran" class="form-label">Lampiran (opsional)</label>
                        <input type="file" name="lampiran" id="lampiran" class="form-control" value="{{ old('isi', $kontak->pesan) }}">
                        <div class="form-text">Format: PDF, gambar, atau teks. Maks 2MB.</div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                    </div>
                    <a href="{{ route('kontakk.show', $kontak->id) }}" class="mt-2 d-block text-center">← Kembali ke Detail</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
