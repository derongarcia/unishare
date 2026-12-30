@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
    <h1 class="h4 mb-3">Item Categories</h1>

    <form method="POST" action="{{ route('admin.categories.store') }}" class="row g-2 mb-3">
        @csrf
        <div class="col-md-8">
            <input type="text" name="name" value="{{ old('name') }}" maxlength="50"
                   class="form-control @error('name') is-invalid @enderror" placeholder="Nama kategori baru">
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4"><button class="btn btn-success w-100">Tambah</button></div>
    </form>

    <div class="card">
        <table class="table align-middle mb-0">
            <thead><tr><th>Nama</th><th class="text-center">Jumlah Barang</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td class="fw-semibold">{{ $category->name }}</td>
                        <td class="text-center">{{ $category->items_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline"
                                  onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" @disabled($category->items_count > 0)>Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection