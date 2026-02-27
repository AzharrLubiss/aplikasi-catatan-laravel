@extends('layouts.app')

@section('title', 'Daftar Kontak')

@section('content')
<div class="row justify-content-between mb-3">
    <div class="col">
        <h2>Daftar Kontak punya {{ Auth::user()->name }}</h2>
    </div>
    <div class="col-auto">
        <a href="{{ route('kontakk.create') }}" class="btn btn-success">+ Tambah Baru</a>
    </div>
</div>


@if($kontak->count() > 0)
    <div class="row">
        @foreach($kontak as $item)
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-header">
                        {{ $item->nama }}
                        <small class="text-muted float-end">{{ $item->created_at->format('d M Y H:i') }}</small>
                    </div>
                    <div class="card-body">
                        <p class="card-text">Email: {{ Str::limit($item->email, 100) }}</p>
                        <p class="card-text">Pesan: {{ Str::limit($item->pesan, 100) }}</p>
                        <a href="{{ route('kontakk.show', $item->id) }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                        <a href="{{ route('kontakk.edit', $item->id) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                        <form action="{{ route('kontakk.destroy', $item->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin?')">Hapus</button>
                        </form>
                        @if($item->lampiran)
                            <small class="text-muted">📎 Ada lampiran</small>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="alert alert-info">
        Belum ada kontak. <a href="{{ route('kontakk.create') }}">Buat kontak pertama!</a>
    </div>
@endif
@endsection