@extends('layouts.app')

@section('title', 'Form Input Mahasiswa')

@section('content')
<div class="card p-4">
    <h4 class="mb-3">Form Tambah Mahasiswa</h4>
    <form action="#" method="POST">
        <div class="mb-3">
            <label class="form-label">NIM</label>
            <input type="text" class="form-control" placeholder="Masukkan NIM">
        </div>
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" placeholder="Masukkan Nama">
        </div>
        <div class="mb-3">
            <label class="form-label">Program Studi</label>
            <select class="form-select">
                <option>Teknik Informatika</option>
                <option>Sistem Informasi</option>
                <option>Teknik Komputer</option>
            </select>
        </div>
        <button type="button" class="btn btn-primary">Simpan Data</button>
    </form>
</div>
@endsection