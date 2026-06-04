<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Siswa Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow rounded-3">
                <div class="card-header bg-primary text-white py-3 fw-bold fs-5">📝 Form Pendaftaran Siswa Baru</div>
                <div class="card-body p-4">
                    <form action="{{ route('siswa.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">NISN</label>
                                <input type="text" name="nisn" class="form-control @error('nisn') is-invalid @enderror" placeholder="Masukkan 10 digit NISN" value="{{ old('nisn') }}">
                                @error('nisn') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" placeholder="Nama Lengkap Siswa" value="{{ old('nama') }}">
                                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Kelas</label>
                                <select name="kelas" class="form-select">
                                    <option value="X">Kelas X</option>
                                    <option value="XI">Kelas XI</option>
                                    <option value="XII">Kelas XII</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Jurusan</label>
                                <input type="text" name="jurusan" class="form-control @error('jurusan') is-invalid @enderror" placeholder="Contoh: RPL, TKJ, MIPA" value="{{ old('jurusan') }}">
                                @error('jurusan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">Alamat Rumah</label>
                                <textarea name="alamat" class="form-control" rows="3" placeholder="Alamat lengkap tempat tinggal siswa">{{ old('alamat') }}</textarea>
                            </div>
                        </div>
                        <div class="mt-4 text-end">
                            <a href="{{ route('siswa.index') }}" class="btn btn-secondary px-4 me-2">Batal</a>
                            <button type="submit" class="btn btn-primary px-4">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>