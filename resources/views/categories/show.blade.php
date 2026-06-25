@extends('layouts.master')

@section('title', 'Detail Kategori')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Detail Kategori</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('categories.edit', $category) }}" class="btn btn-warning">
            <i class="bi bi-pencil me-1"></i> Edit
        </a>
        <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Kembali</a>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="mb-3">
            <label class="form-label text-muted">Nama</label>
            <div class="form-control bg-light">{{ $category->name }}</div>
        </div>
        <div class="mb-3">
            <label class="form-label text-muted">Slug</label>
            <div class="form-control bg-light">{{ $category->slug }}</div>
        </div>
        <div class="mb-3">
            <label class="form-label text-muted">Deskripsi</label>
            <div class="form-control bg-light">{{ $category->description ?: '-' }}</div>
        </div>
        <div class="mb-3">
            <label class="form-label text-muted">Status</label>
            <div>
                @if ($category->is_active)
                    <span class="badge bg-success">Aktif</span>
                @else
                    <span class="badge bg-secondary">Nonaktif</span>
                @endif
            </div>
        </div>
    </div>
</div>

@if ($category->products->count())
<div class="card border-0 shadow-sm mt-4">
    <div class="card-header bg-white">
        <h6 class="mb-0">Produk dalam Kategori Ini</h6>
    </div>
    <div class="card-body">
        <ul class="mb-0">
            @foreach ($category->products as $product)
                <li>{{ $product->name }} — {{ $product->formatted_price }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endif
@endsection