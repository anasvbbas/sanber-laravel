@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title fw-semibold mb-4">Buat Transaksi Baru</h5>

    <form action="{{ route('transactions.store') }}" method="POST">
      @csrf
      
      <div class="mb-3">
        <label for="product_id" class="form-label">Produk</label>
        <select class="form-select @error('product_id') is-invalid @enderror" id="product_id" name="product_id" required>
          <option value="">Pilih Produk (Stok > 0)</option>
          @foreach ($products as $product)
            <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
              {{ $product->name }} (Stok: {{ $product->stock }})
            </option>
          @endforeach
        </select>
        @error('product_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label for="type" class="form-label">Jenis Transaksi</label>
        <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
          <option value="">Pilih Jenis</option>
          <option value="out" {{ old('type') == 'out' ? 'selected' : '' }}>OUT (Penjualan/Barang Keluar)</option>
          <option value="in" {{ old('type') == 'in' ? 'selected' : '' }}>IN (Pembelian/Barang Masuk)</option>
        </select>
        @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label for="amount" class="form-label">Jumlah</label>
        <input type="number" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount') }}" required min="1">
        @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <div class="mb-3">
        <label for="notes" class="form-label">Catatan (Opsional)</label>
        <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
        @error('notes') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>
      
      <button type="submit" class="btn btn-primary">Catat Transaksi</button>
      <a href="{{ route('transactions.index') }}" class="btn btn-light">Batal</a>
    </form>
    
  </div>
</div>
@endsection
