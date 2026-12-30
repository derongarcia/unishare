@extends('layouts.admin')

@section('title', 'Items')

@section('content')
    <h1 class="h4 mb-3">Items</h1>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama barang">
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3"><button class="btn btn-success w-100">Filter</button></div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr><th>Barang</th><th>Pemilik</th><th>Kategori</th><th>Harga</th><th>Status</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td><a href="{{ route('borrowing.show', $item) }}" class="fw-semibold">{{ $item->name }}</a></td>
                            <td><a href="{{ route('admin.users.show', $item->user) }}">{{ $item->user->name }}</a></td>
                            <td>{{ $item->category->name }}</td>
                            <td class="text-nowrap">{{ $item->priceLabel() }}</td>
                            <td>
                                @if ($item->is_booked)
                                    <span class="badge text-bg-warning">Booked</span>
                                @elseif ($item->is_available)
                                    <span class="badge text-bg-success">Available</span>
                                @else
                                    <span class="badge text-bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <form method="POST" action="{{ route('admin.items.toggle', $item) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-outline-secondary">{{ $item->is_available ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.items.destroy', $item) }}" class="d-inline"
                                      onsubmit="return confirm('Hapus barang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada barang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>
@endsection