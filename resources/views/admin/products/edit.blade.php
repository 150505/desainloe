@extends('admin.layout')

@section('title', 'Edit Produk - Admin')

@section('content')
  <div class="mb-4">
    <h2 style="font-weight:800;">Edit Produk</h2>
    <div class="muted small">Update data produk, ganti gambar bila perlu.</div>
  </div>

  <div class="card-soft p-4 p-md-5">
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="d-flex align-items-center gap-3 mb-4">
        <div class="thumb" style="width:100px;height:100px;">
          @if($product->image)
            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
          @else
            IMG
          @endif
        </div>
        <div class="muted small">
          Upload gambar baru untuk mengganti yang lama.
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Nama</label>
        <input name="name" value="{{ old('name', $product->name) }}" class="form-control input-soft">
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Deskripsi</label>
        <textarea name="description" class="form-control input-soft" rows="3">{{ old('description', $product->description) }}</textarea>
      </div>

      <div class="row g-3">
        <div class="col-12 col-md-6">
          <label class="form-label fw-semibold">Harga (angka)</label>
          <input name="price" type="number" min="0" value="{{ old('price', $product->price) }}" class="form-control input-soft">
        </div>

        <div class="col-12 col-md-6">
          <label class="form-label fw-semibold">Gambar baru</label>
          <input name="image" type="file" class="form-control input-soft">
          <div class="muted small mt-1">Max 2MB.</div>
        </div>
      </div>

      <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary-custom" type="submit">Update</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-custom">Kembali</a>
      </div>
    </form>
  </div>
@endsection
