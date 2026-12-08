@extends('layouts.app')
@section('title', 'Cari Gambar Mirip')
@section('content')
<h3>Cari Gambar Berdasarkan Kemiripan Warna</h3>
<p class="text-muted">Unggah sebuah gambar, lalu sistem akan mencari gambar di database yang warnanya paling mirip.</p>
<form action="{{ route('images.search') }}" method="POST" enctype="multipart/form-data" class="card card-body col-md-6">
    @csrf
    <div class="mb-3">
        <label class="form-label">Pilih Gambar Query</label>
        <input type="file" name="image" class="form-control" accept="image/*">
    </div>
    <button type="submit" class="btn btn-primary">Cari Gambar Mirip</button>
</form>
@endsection
