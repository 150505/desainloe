@extends('admin.layout')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h1 class="mb-1">Admin FAQ</h1>
    <div class="text-muted">Tambah, edit, hapus FAQ yang tampil di user site.</div>
  </div>

  <a href="{{ route('admin.faqs.create') }}" class="btn btn-dark">
    + Tambah FAQ
  </a>
</div>

@if (session('message'))
  <div class="alert alert-success">{{ session('message') }}</div>
@endif

<div class="card">
  <div class="card-body">
    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Pertanyaan</th>
            <th>Status</th>
            <th class="text-end">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($faqs as $faq)
            <tr>
              <td>
                <div class="fw-semibold">{{ $faq->question }}</div>
                <div class="text-muted small">{{ \Illuminate\Support\Str::limit($faq->answer, 80) }}</div>
              </td>
              <td>
                @if($faq->is_active)
                  <span class="badge bg-success">Aktif</span>
                @else
                  <span class="badge bg-secondary">Nonaktif</span>
                @endif
              </td>
              <td class="text-end">
                <a href="{{ route('admin.faqs.edit', $faq->id) }}" class="btn btn-outline-custom btn-sm">Edit</a>
                
                <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Yakin hapus FAQ ini?')">
                  @csrf
                  @method('DELETE')
                  <button class="btn btn-outline-danger btn-sm">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="3" class="text-center text-muted py-4">Belum ada FAQ.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-3">
      {{ $faqs->links() }}
    </div>
  </div>
</div>
@endsection
