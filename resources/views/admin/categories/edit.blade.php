@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
    <a href="{{ route('admin.categories.index') }}" class="btn btn-link px-0 mb-2">&larr; Kembali</a>
    <h1 class="h4 mb-3">Edit Kategori</h1>

    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="card card-body" style="max-width: 480px">
        @csrf
        @method('PUT')
        <label class="form-label">Nama</label>
        <input type="text" name="name" value="{{ old('name', $category->name) }}" maxlength="50"
               class="form-control @error('name') is-invalid @enderror">
        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <button class="btn btn-success mt-3">Simpan</button>
    </form>
@endsection