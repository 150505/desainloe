<div class="nav-wrap">
  <div class="container py-3">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">

      {{-- Brand --}}
      <a class="brand d-flex align-items-center gap-2" href="{{ route('admin.products.index') }}">
        <img src="{{ asset('images/Logo_DL.png') }}"
             alt="DesainLoe"
             style="height:34px"
             onerror="this.style.display='none'">
        <span>DesainLoe</span>
        <span class="badge text-bg-light border ms-1">Admin</span>
      </a>

      {{-- Menu Admin --}}
      <div class="d-flex flex-wrap align-items-center gap-2">
        <a class="nav-pill" href="{{ route('admin.orders.index') }}">Orders</a>

        <span class="muted" style="opacity:.6;">|</span>

        <a class="nav-pill" href="{{ route('admin.products.index') }}">Products</a>
        <a class="nav-pill" href="{{ route('admin.customers.index') }}">Customers</a>
        <a class="nav-pill" href="{{ route('admin.reports.sales') }}">Sales</a>
        <a class="nav-pill" href="{{ route('admin.faqs.index') }}">FAQ</a>
      </div>

      {{-- Right Actions --}}
      <div class="d-flex flex-wrap align-items-center gap-2 ms-auto">
        <a class="nav-pill" href="{{ url('/dashboard') }}" title="Back to User">
          <i class="bi bi-house-door me-1"></i> User Site
        </a>

        <form method="POST" action="{{ route('admin.logout') }}" class="m-0">
          @csrf
          <button class="nav-pill" type="submit" title="Logout">
            <i class="bi bi-box-arrow-right"></i>
          </button>
        </form>
      </div>

    </div>
  </div>
</div>
