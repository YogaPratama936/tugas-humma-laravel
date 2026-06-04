<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi Sekolah - Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .navbar-sekolah { background-color: #1e3a8a; } /* Biru Navy khas Sekolah */
    </style>
</head>
<body>

<nav class="navbar navbar-dark navbar-sekolah mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">🏫 SIAKAD SMA NEGERI 1</a>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark">Data Induk Siswa</h4>
        <a href="{{ route('siswa.create') }}" class="btn btn-primary px-4 shadow">+ Tambah Siswa Baru</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <strong>Berhasil!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark" style="background-color: #2c3e50;">
                        <tr>
                            <th class="ps-4 py-3">NISN</th>
                            <th class="py-3">Nama Lengkap</th>
                            <th class="py-3">Kelas</th>
                            <th class="py-3">Jurusan</th>
                            <th class="py-3">Alamat</th>
                            <th class="text-center pe-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($siswas as $siswa)
                        <tr>
                            <td class="ps-4 fw-bold text-primary">{{ $siswa->nisn }}</td>
                            <td class="fw-semibold">{{ $siswa->nama }}</td>
                            <td><span class="badge bg-info text-dark px-2.5 py-2 fs-6">{{ $siswa->kelas }}</span></td>
                            <td>{{ $siswa->jurusan }}</td>
                            <td>{{ $siswa->alamat ?? '-' }}</td>
                            <td class="text-center pe-4">
                                <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus siswa ini?')">
                                    <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn btn-sm btn-warning text-dark px-3 me-1">Edit</a>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger px-3">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5 fs-5">Belum ada data siswa yang tercatat.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>