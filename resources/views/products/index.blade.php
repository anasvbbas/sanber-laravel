@extends('layouts.app')

@section('content')
<div class="container-fluid">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="card-title fw-semibold">List Product</h5>
    
    @if(auth()->user()->role == 'admin')
      <a href="{{ route('products.create') }}" class="btn btn-primary">
        <i class="ti ti-plus"></i> Tambah Produk
      </a>
    @endif
  </div>

  @if (session('success'))
    <div class="alert alert-success" role="alert">
      {{ session('success') }}
    </div>
  @endif
  @if (session('error'))
    <div class="alert alert-danger" role="alert">
      {{ session('error') }}
    </div>
  @endif

  <div class="row">
    @forelse ($products as $product)
      <div class="col-md-4 col-lg-3">
        <div class="card">
          
          <img src="{{ Storage::url($product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
          
          <div class="card-body">
            <span class="badge bg-secondary mb-2">{{ $product->category->name }}</span>
            <h5 class="card-title">{{ $product->name }}</h5>
            
            <p class="card-text fw-bold fs-5">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <p class="card-text">Jumlah Stok: {{ $product->stock }}</p>

            <div class="d-flex">
              <p class="card-text me-2">{{ Str::limit($product->description, 50) }}</p>
              <a href="#" class="btn btn-info btn-sm">Read More</a>
            </div>
            
            @if(auth()->user()->role == 'admin')
                <div class="d-flex mt-3">
                  <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm me-2">
                    <i class="ti ti-edit"></i> Edit
                  </a>
                  
                  <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus produk ini?')">
                      <i class="ti ti-trash"></i> Delete
                    </button>
                  </form>
                </div>
            @endif
          </div>
        </div>
      </div>
    @empty
      <div class="col-12">
        <div class="alert alert-info" role="alert">
          Data produk masih kosong. Silakan tambah data.
        </div>
      </div>
    @endforelse
  </div>
</div>
@endsection