@extends('layouts.app')

@section('title', $kontak->judul)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>{{ $kontak->nama }}</span>
                <small class="text-muted">{{ $kontak->created_at->format('d F Y, H:i') }}</small>
            </div>
            <div class="card-body">
                <p class="card-text">Email: {!! nl2br(e($kontak->email)) !!}</p>
                <p class="card-text">Pesan: {!! nl2br(e($kontak->pesan)) !!}</p>
            </div>
            @if($kontak->lampiran)
                <hr>
                <p class="mb-0"><strong>Lampiran:</strong></p>
                @php
                    $ext = pathinfo($kontak->lampiran, PATHINFO_EXTENSION);
                @endphp
                @if(in_array($ext, ['jpg', 'jpeg', 'png']))
                    <img src="{{ asset('storage/public/lampiran/' . $kontak->lampiran) }}" alt="Lampiran" class="img-fluid mt-2" style="max-height:300px;">
                @else
                    <a href="{{ asset('storage/public/lampiran/' . $kontak->lampiran) }}" target="_blank" class="btn btn-outline-secondary btn-sm mt-2">
                        📎 Lihat Lampiran
                    </a>
                @endif
            @endif

            <div class="card-footer text-end">
                <a href="{{ route('kontakk.index') }}" class="btn btn-secondary">← Kembali</a>
                <a href="{{ route('kontakk.edit', $kontak->id) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('kontakk.destroy', $kontak->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin?')">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
