@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title fw-semibold mb-4">Tambah Kategori Baru</h5>

    <form action="{{ route('categories.store') }}" method="POST">
      @csrf
      
      <div class="mb-3">
        <label for="name" class="form-label">Nama Kategori</label>
        <input type="text" 
               class="form-control @error('name') is-invalid @enderror" 
               id="name" 
               name="name" 
               value="{{ old('name') }}"
               required>
        
        @error('name')
          <div class="invalid-feedback">
            {{ $message }}
          </div>
        @enderror
      </div>
      
      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="{{ route('categories.index') }}" class="btn btn-light">Batal</a>
    </form>
    
  </div>
</div>
@endsection