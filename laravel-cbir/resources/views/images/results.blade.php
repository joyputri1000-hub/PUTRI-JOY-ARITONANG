@extends('layouts.app')
@section('title', 'Hasil Pencarian')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Hasil Pencarian Gambar</h3>
    <a href="{{ route('images.search.form') }}" class="btn btn-secondary">Cari Lagi</a>
</div>
<div class="card card-body mb-4 col-md-4">
    <strong>Gambar Query:</strong>
    <img src="{{ $queryPreview }}" class="img-fluid rounded mt-2">
</div>
<div class="row">
    @forelse ($results as $item)
    <div class="col-md-3 mb-4">
        <div class="card h-100">
            <img src="{{ asset('storage/' . $item['image']->image_path) }}" class="card-img-top" style="height: 180px; object-fit: cover;">
            <div class="card-body">
                <h6>#{{ $loop->iteration }} - {{ $item['image']->name }}</h6>
                <p class="mb-1">Kemiripan: <strong>{{ $item['percent'] }}%</strong></p>
                <span class="badge bg-info text-dark">{{ $item['label'] }}</span>
            </div>
        </div>
    </div>
    @empty
    <p>Belum ada gambar yang memiliki fitur di database.</p>
    @endforelse
</div>
@endsection
