@extends('admin.layout')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <div>
    <h1 class="mb-1">Edit FAQ</h1>
    <div class="text-muted">Ubah FAQ yang tampil di user site.</div>
  </div>

  <a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-custom">
    Kembali
  </a>
</div>

@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="card">
  <div class="card-body">
    <form method="POST" action="{{ route('admin.faqs.update', $faq) }}">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label class="form-label">Pertanyaan</label>
        <input
          type="text"
          name="question"
          class="form-control"
          value="{{ old('question', $faq->question) }}"
          maxlength="200"
          required
        >
      </div>

      <div class="mb-3">
        <label class="form-label">Jawaban</label>
        <textarea
          name="answer"
          class="form-control"
          rows="5"
          maxlength="1000"
          required
        >{{ old('answer', $faq->answer) }}</textarea>
      </div>

      <div class="form-check mb-3">
        <input class="form-check-input" type="checkbox" name="is_active" id="is_active"
               value="1" {{ old('is_active', $faq->is_active) ? 'checked' : '' }}>
        <label class="form-check-label" for="is_active">
          Aktif (tampil di user site)
        </label>
      </div>

      <div class="d-flex gap-2 justify-content-end">
        <a href="{{ route('admin.faqs.index') }}" class="btn btn-outline-custom">Batal</a>
        <button class="btn btn-dark" type="submit">Update</button>
      </div>
    </form>
  </div>
</div>
@endsection
