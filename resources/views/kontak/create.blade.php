@extends('layouts.app')

@section('title', 'Tambah Kontak')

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
            <div class="card-header">Tambah Kontak Baru</div>
            <div class="card-body">
                <form method="POST" action="{{ route('kontakk.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="Nama" class="form-label">Nama</label>
                        <input type="text" name="nama" id="nama" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="text" name="email" id="email" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="pesan" class="form-label">Pesan</label>
                        <textarea name="pesan" id="pesan" class="form-control" rows="5"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="lampiran" class="form-label">Lampiran (opsional)</label>
                        <input type="file" name="lampiran" id="lampiran" class="form-control">
                        <div class="form-text">Format: PDF, gambar, atau teks. Maks 2MB.</div>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Kontak</button>
                    <a href="{{ route('kontakk.index') }}" class="mt-2 d-block text-center">← Kembali ke Daftar</a>
                </form>

            </div>
        </div>
    </div>
</div>
@endsection
