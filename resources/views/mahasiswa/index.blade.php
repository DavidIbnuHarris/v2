@extends('layouts.app')

@section('title', 'Daftar Mahasiswa')

@section('content')
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Data Mahasiswa</h4>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th width="5%">No</th>
                    <th width="20%">NIM</th>
                    <th width="35%">Nama Lengkap</th>
                    <th width="25%">Program Studi</th>
                    <th width="15%">Semester</th>
                </tr>
            </thead>
            <tbody>
                @foreach($mahasiswa as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->nim }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->prodi }}</td>
                    <td>{{ $item->semester }}</td>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection