@extends('admin.layout')

@section('title', 'Create Order - Admin DesainLoe')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <div class="h4 mb-1" style="font-weight:800;">Create Order</div>
    <div class="muted small">Buat order produk setelah deal via WhatsApp.</div>
  </div>
  <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-custom">Kembali</a>
</div>

<div class="card-soft p-4">
  <form method="POST" action="{{ route('admin.orders.store') }}">
    @csrf

    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label fw-semibold">Customer</label>
        <select name="user_id" class="form-select input-soft" required>
          <option value="">-- pilih customer --</option>
          @foreach($users as $u)
            <option value="{{ $u->id }}" @selected(old('user_id')==$u->id)>
              {{ $u->name }} ({{ $u->email }})
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label fw-semibold">Status awal</label>
        <select name="status" class="form-select input-soft" required>
          <option value="pending" @selected(old('status')==='pending')>Menunggu</option>
          <option value="in_production" @selected(old('status','in_production')==='in_production')>Diproses</option>
          <option value="shipped" @selected(old('status')==='shipped')>Dikirim</option>
          <option value="completed" @selected(old('status')==='completed')>Selesai</option>
        </select>
        <div class="muted small mt-1">Biasanya setelah deal WA: pilih <b>Diproses</b>.</div>
      </div>
    </div>

    <hr class="my-4">

    <div class="d-flex justify-content-between align-items-center mb-2">
      <div>
        <div class="fw-semibold">Item Pesanan</div>
        <div class="muted small">Tambah lebih dari 1 produk & qty bisa beda-beda.</div>
      </div>

      <button type="button" class="btn btn-outline-custom" id="btnAddItem">
        + Tambah Produk
      </button>
    </div>

    <div id="itemsWrap" class="d-flex flex-column gap-2">
      {{-- row 0 --}}
      <div class="row g-2 align-items-end item-row">
        <div class="col-md-6">
          <label class="form-label fw-semibold">Product</label>
          <select name="items[0][product_id]" class="form-select input-soft" required>
            <option value="">-- pilih produk --</option>
            @foreach($products as $p)
              <option value="{{ $p->id }}">
                {{ $p->name }} @if(!is_null($p->price)) (Rp {{ number_format($p->price,0,',','.') }}) @endif
              </option>
            @endforeach
          </select>
        </div>

        <div class="col-md-2">
          <label class="form-label fw-semibold">Qty</label>
          <input type="number" name="items[0][qty]" class="form-control input-soft" value="1" min="1" max="999" required>
        </div>

        <div class="col-md-3">
          <label class="form-label fw-semibold">Override harga (opsional)</label>
          <input type="number" name="items[0][price]" class="form-control input-soft" min="0" placeholder="kosongkan jika ikut harga produk">
        </div>

        <div class="col-md-1 d-grid">
          <button type="button" class="btn btn-outline-custom btn-remove" disabled>Hapus</button>
        </div>
      </div>
    </div>

    <div class="d-flex justify-content-end mt-4">
      <button class="btn btn-primary-custom" type="submit">Buat Order</button>
    </div>
  </form>
</div>

<script>
(function(){
  const wrap = document.getElementById('itemsWrap');
  const btnAdd = document.getElementById('btnAddItem');

  function renumber(){
    const rows = wrap.querySelectorAll('.item-row');
    rows.forEach((row, i) => {
      row.querySelectorAll('select,input').forEach(el => {
        el.name = el.name.replace(/items\[\d+\]/, `items[${i}]`);
      });
      const rm = row.querySelector('.btn-remove');
      rm.disabled = rows.length === 1;
    });
  }

  btnAdd.addEventListener('click', () => {
    const first = wrap.querySelector('.item-row');
    const clone = first.cloneNode(true);

    // reset value
    clone.querySelectorAll('select,input').forEach(el => el.value = '');
    const qtyInput = clone.querySelector('input[name$="[qty]"]');
    if(qtyInput) qtyInput.value = 1;

    wrap.appendChild(clone);
    renumber();
  });

  wrap.addEventListener('click', (e) => {
    if(e.target.classList.contains('btn-remove')){
      const rows = wrap.querySelectorAll('.item-row');
      if(rows.length > 1){
        e.target.closest('.item-row').remove();
        renumber();
      }
    }
  });

  renumber();
})();
</script>
@endsection
