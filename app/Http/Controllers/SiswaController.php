<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    // Menampilkan halaman utama (Read)
    public function index()
    {
        $siswas = Siswa::latest()->get();
        return view('siswa.index', compact('siswas'));
    }

    // Menampilkan form tambah siswa (Create)
    public function create()
    {
        return view('siswa.create');
    }

    // Menyimpan data siswa baru ke database (Create)
    public function store(Request $request)
    {
        $request->validate([
            'nisn'   => 'required|unique:siswas,nisn|numeric',
            'nama'   => 'required|string|max:255',
            'kelas'  => 'required',
            'jurusan'=> 'required',
        ]);

        Siswa::create($request->all());

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        // Kosongkan saja karena kita tidak memakai halaman detail terpisah
    }

    // Menampilkan form edit data siswa (Update)
    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    // Memperbarui data siswa di database (Update)
    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nisn'   => 'required|numeric|unique:siswas,nisn,' . $siswa->id,
            'nama'   => 'required|string|max:255',
            'kelas'  => 'required',
            'jurusan'=> 'required',
        ]);

        $siswa->update($request->all());

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui!');
    }

    // Menghapus data siswa (Delete)
    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus!');
    }
}