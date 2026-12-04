@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Form Tambah Mahasiswa</h4>
        <a href="{{ url('/mahasiswa') }}" class="btn btn-secondary btn-sm">
            &larr; Kembali
        </a>
    </div>

    <form action="{{route('mahasiswa.store')}}" method="POST" >
        @csrf
        <div class="mb-3">
            <label for="nim" class="form-label">NIM</label>
            <input type="text" class="form-control" id="nim" name="nim" placeholder="Masukkan NIM">
        </div>

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan Nama Lengkap">
        </div>

        <div class="mb-3">
            <label for="prodi" class="form-label">Program Studi</label>
            <select class="form-select" id="prodi" name="prodi">
                <option selected disabled>-- Pilih Program Studi --</option>
                <option value="Teknik Informatika">Teknik Informatika</option>
                <option value="Sistem Informasi">Sistem Informasi</option>
                <option value="Teknik Komputer">Teknik Komputer</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="umur" class="form-label">Umur</label>
            <input type="number" class="form-control" id="umur" name="umur" placeholder="Contoh: 21">
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap"></textarea>
        </div>

        <div class="d-flex gap-2">
            <!-- Murni tombol tampilan tanpa logic backend Laravel -->
            <button type="submit" class="btn btn-primary">
                Simpan
            </button>
            <button type="reset" class="btn btn-outline-secondary">Reset</button>
        </div>
    </form>
</div>
@endsection