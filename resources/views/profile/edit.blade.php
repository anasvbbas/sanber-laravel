@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Edit Profil</h5>

        @if (session('success'))
            <div class="alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
        
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('patch')

            <div class="mb-3">
                <label for="name" class="form-label">Nama</label>
                <input type="text" 
                       class="form-control @error('name') is-invalid @enderror" 
                       id="name" 
                       name="name" 
                       value="{{ old('name', auth()->user()->name) }}" 
                       required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="age" class="form-label">Umur (Age)</label>
                <input type="number" 
                       class="form-control @error('age') is-invalid @enderror" 
                       id="age" 
                       name="age" 
                       value="{{ old('age', $profile->age ?? '') }}" 
                       min="1">
                @error('age')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="biodata" class="form-label">Biodata</label>
                <textarea class="form-control @error('biodata') is-invalid @enderror" 
                          id="biodata" 
                          name="biodata" 
                          rows="3">{{ old('biodata', $profile->biodata ?? '') }}</textarea>
                @error('biodata')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>
@endsection