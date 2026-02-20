@extends('admin.layout')

@section('title', 'Tambah Produk - Admin')

@section('content')
  <div class="mb-4">
    <h2 style="font-weight:800;">Tambah Produk</h2>
    <div class="muted small">Isi data produk dan upload gambar (opsional).</div>
  </div>

  <div class="card-soft p-4 p-md-5">
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
        <label class="form-label fw-semibold">Nama</label>
        <input name="name" value="{{ old('name') }}" class="form-control input-soft" placeholder="Contoh: Kaos Combed 30s">
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">Deskripsi</label>
        <textarea name="description" class="form-control input-soft" rows="3" placeholder="Deskripsi singkat...">{{ old('description') }}</textarea>
      </div>

      <div class="row g-3">
        <div class="col-12 col-md-6">
          <label class="form-label fw-semibold">Harga (angka)</label>
          <input name="price" type="number" min="0" value="{{ old('price', 0) }}" class="form-control input-soft">
        </div>

        <div class="col-12 col-md-6">
          <label class="form-label fw-semibold">Gambar (jpg/png/webp)</label>
          <input name="image" type="file" class="form-control input-soft">
          <div class="muted small mt-1">Max 2MB.</div>
        </div>
      </div>

      <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary-custom" type="submit">Simpan</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-custom">Batal</a>
      </div>
    </form>
  </div>
@endsection
