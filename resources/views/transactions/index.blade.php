@extends('layouts.app')

@php
    use Illuminate\Support\Facades\Storage; // <-- TAMBAHKAN INI
@endphp

@section('content')
<div class="card">
  <div class="card-body">
    {{-- ... (Sisa kode transaksi di sini) ... --}}
    
    <div class="table-responsive">
      <table class="table table-striped">
        <thead>
          <tr>
            {{-- ... --}}
          </tr>
        </thead>
        <tbody>
          
          @forelse ($transactions as $transaction)
            <tr>
              <th scope="row">{{ $loop->iteration }}</th>
              <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
              <td>
                  {{-- PERHATIKAN: Sekarang Storage::url BERFUNGSI --}}
                  <img src="{{ Storage::url($transaction->product->image) }}" alt="" style="width: 50px; height: 50px; object-fit: cover; border-radius: 5px;" class="me-2">
                  {{ $transaction->product->name }}
              </td>
              {{-- ... --}}
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center">Belum ada data transaksi.</td>
            </tr>
          @endforelse
          
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection