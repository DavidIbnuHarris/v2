@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row g-3">
    <div class="col-md-4">
        <div class="card p-3 border-start border-primary border-4">
            <h6 class="text-muted">Total Mahasiswa</h6>
            <h3>15</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 border-start border-success border-4">
            <h6 class="text-muted">Program Studi</h6>
            <h3>3</h3>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3 border-start border-warning border-4">
            <h6 class="text-muted">Tahun Akademik</h6>
            <h3>2026/2027</h3>
        </div>
    </div>
</div>
@endsection