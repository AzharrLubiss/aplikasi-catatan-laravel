<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kontak;
use Illuminate\Support\Facades\Storage;

class KontakkController extends Controller
{
    public function index()
    {
         $kontak = Kontak::all();
        return view('kontak.index', compact('kontak'));
    }

    public function create()
    {
        return view('kontak.create');
    }

    public function store(Request $request)
    {
        $request->validate([
        'nama' => 'required|max:100',
        'email' => 'required|email',
        'pesan' => 'required',
        'lampiran' => 'nullable|file|mimes:jpg,jpeg,png,pdf,txt|max:2048'
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.max' => 'Nama maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'pesan.required' => 'Pesan wajib diisi.',
            'lampiran.file' => 'Lampiran harus berupa file.',
            'lampiran.mimes' => 'Lampiran harus berformat jpg, jpeg, png, pdf, atau txt.',
            'lampiran.max' => 'Ukuran lampiran maksimal 2MB.'
        ]);

        $data = $request->only(['nama', 'email', 'pesan']);
         if ($request->hasFile('lampiran')) {
            $file = $request->file('lampiran');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/lampiran', $filename);
            $data['lampiran'] = $filename;
        }

        Kontak::create($data);
        return redirect(route('kontakk.index'))->with('sukses', 'Kontak berhasil disimpan!');
    }

    public function show($id)
    {
    $kontak = Kontak::findOrFail($id);
    return view('kontak.show', compact('kontak'));
    }

    public function edit($id)
    {
    $kontak = Kontak::findOrFail($id);
    return view('kontak.edit', compact('kontak'));
    }

    public function update(Request $request, $id)
    {
    $request->validate([
        'nama' => 'required|max:100',
        'email' => 'required|email',
        'pesan' => 'required',
        'lampiran' => 'nullable|file|mimes:jpg,jpeg,png,pdf,txt|max:2048'
    ], [
        'nama.required' => 'Nama wajib diisi.',
        'nama.max' => 'Nama maksimal 100 karakter.',
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'pesan.required' => 'Pesan wajib diisi.',
        'lampiran.file' => 'Lampiran harus berupa file.',
        'lampiran.mimes' => 'Lampiran harus berformat jpg, jpeg, png, pdf, atau txt.',
        'lampiran.max' => 'Ukuran lampiran maksimal 2MB.'
        ]);
    $kontak = Kontak::findOrFail($id);
    $data = $request->only(['nama', 'email', 'pesan']);
    if ($request->hasFile('lampiran')) {
        // Hapus file lama jika ada
        if ($kontak->lampiran) {
            Storage::delete('public/lampiran/' . $kontak->lampiran);
        }
        $file = $request->file('lampiran');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->storeAs('public/lampiran', $filename);
        $data['lampiran'] = $filename;
    }
    $kontak->update($data);
    return redirect(route('kontakk.show', $kontak->id))->with('sukses', 'Kontak berhasil diperbarui!');
    }

    public function destroy($id)
    {
    $kontak = Kontak::findOrFail($id);
    $kontak->delete();
    return redirect(route('kontakk.index'))->with('sukses', 'kontak berhasil dihapus.');
    }


}
