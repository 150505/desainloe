@extends('admin.layout')

@section('title', 'Admin Products - DesainLoe')

@section('content')
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h2 class="mb-1" style="font-weight:800;">Admin Products</h2>
      <div class="muted small">Tambah, edit, hapus produk dan upload gambar.</div>
    </div>

    <a href="{{ route('admin.products.create') }}" class="btn btn-primary-custom">
      + Tambah Produk
    </a>
  </div>

  <div class="card-soft p-3 p-md-4">
    <div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead>
          <tr class="muted">
            <th>Gambar</th>
            <th>Nama</th>
            <th>Harga</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($products as $product)
            <tr>
              <td style="width:110px;">
                <div class="thumb">
                  @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
                  @else
                    IMG
                  @endif
                </div>
              </td>
              <td>
                <div class="fw-semibold">{{ $product->name }}</div>
                <div class="muted small">{{ \Illuminate\Support\Str::limit($product->description, 70) }}</div>
              </td>
              <td class="fw-semibold">
                Rp {{ number_format($product->price, 0, ',', '.') }}
              </td>
              <td class="text-end">
                <div class="d-flex justify-content-end gap-2">
                  <a class="btn btn-outline-custom btn-sm" href="{{ route('admin.products.edit', $product) }}">Edit</a>

                  <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                        onsubmit="return confirm('Yakin hapus produk ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-custom btn-sm" type="submit">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center muted py-4">
                Produk masih kosong.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-3">
      {{ $products->links() }}
    </div>
  </div>
@endsection
