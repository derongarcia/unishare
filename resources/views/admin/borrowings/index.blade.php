@extends('layouts.admin')

@section('title', 'Borrowing')

@section('content')
    <h1 class="h4 mb-3">Borrowing</h1>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari barang / peminjam">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach (\App\Http\Controllers\Admin\BorrowingController::STATUSES as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>
                        {{ $status === 'overdue' ? 'Terlambat' : ucfirst($status) }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3"><button class="btn btn-success w-100">Filter</button></div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr><th>#</th><th>Barang</th><th>Pemilik</th><th>Peminjam</th><th>Periode</th><th>Total</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    @forelse ($borrows as $borrow)
                        <tr>
                            <td class="text-muted">{{ $borrow->id }}</td>
                            <td class="fw-semibold">{{ $borrow->item->name }}</td>
                            <td>{{ $borrow->item->user->name }}</td>
                            <td>{{ $borrow->borrower->name }}</td>
                            <td class="small text-nowrap">{{ $borrow->start_date->format('d M') }} – {{ $borrow->end_date->format('d M Y') }}</td>
                            <td class="text-nowrap">{{ \App\Models\Item::rupiah($borrow->total_price) }}</td>
                            <td>
                                <span class="badge {{ $borrow->isOverdue() ? 'text-bg-danger' : 'text-bg-light' }}">
                                    {{ $borrow->isOverdue() ? 'Terlambat' : ucfirst($borrow->status) }}
                                </span>
                            </td>
                            <td><a href="{{ route('admin.borrowings.show', $borrow) }}" class="btn btn-sm btn-outline-secondary">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada peminjaman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $borrows->links('pagination::bootstrap-5') }}</div>
@endsection