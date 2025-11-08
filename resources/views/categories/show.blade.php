@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h5 class="card-title fw-semibold">Detail Kategori: {{ $category->name }}</h5>
      <a href="{{ route('categories.index') }}" class="btn btn-light">
        <i class="ti ti-arrow-left"></i> Kembali
      </a>
    </div>

    <div class="mb-4">
        <h6>ID Kategori: <span class="fw-normal">{{ $category->id }}</span></h6>
        <h6>Dibuat: <span class="fw-normal">{{ $category->created_at->format('d M Y') }}</span></h6>
    </div>

    <hr>

    <h5 class="card-title fw-semibold mb-3">Daftar Produk di Kategori Ini</h5>
    
    <div class="table-responsive">
      <table class="table table-striped">
        <thead>
          <tr>
            <th scope="col">#</th>
            <th scope="col">Nama Produk</th>
            <th scope="col">Harga</th>
            <th scope="col">Stok</th>
          </tr>
        </thead>
        <tbody>
          
          @forelse ($category->products as $product)
            <tr>
              <th scope="row">{{ $loop->iteration }}</th>
              <td>{{ $product->name }}</td>
              <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
              <td>{{ $product->stock }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center">Belum ada produk untuk kategori ini.</td>
            </tr>
          @endforelse
          
        </tbody>
      </table>
    </div>

  </div>
</div>
@endsection