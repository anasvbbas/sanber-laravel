@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h5 class="card-title fw-semibold">Data Kategori</h5>
      
      <a href="{{ route('categories.create') }}" class="btn btn-primary">
        <i class="ti ti-plus"></i> Tambah Kategori
      </a>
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

    <div class="table-responsive">
      <table class="table table-striped">
        <thead>
          <tr>
            <th scope="col">#</th>
            <th scope="col">Nama Kategori</th>
            <th scope="col">Aksi</th>
          </tr>
        </thead>
        <tbody>
          
          @forelse ($categories as $category)
            <tr>
              <th scope="row">{{ $loop->iteration }}</th>
              <td>{{ $category->name }}</td>
              <td>
                <a href="{{ route('categories.show', $category->id) }}" class="btn btn-info btn-sm me-1">
                  <i class="ti ti-eye"></i> Detail
                </a>
                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning btn-sm me-1">
                  <i class="ti ti-edit"></i> Edit
                </a>
                
                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">
                    <i class="ti ti-trash"></i> Delete
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="3" class="text-center">Data kategori masih kosong.</td>
            </tr>
          @endforelse
          
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection