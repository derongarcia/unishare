@extends('layouts.admin')

@section('title', 'Peminjaman #' . $borrow->id)

@section('content')
    <a href="{{ route('admin.borrowings.index') }}" class="btn btn-link px-0 mb-2">&larr; Kembali</a>

    <div class="card mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <h1 class="h5 fw-bold mb-3">Peminjaman #{{ $borrow->id }} · {{ $borrow->item->name }}</h1>
                <span class="badge align-self-start {{ $borrow->isOverdue() ? 'text-bg-danger' : 'text-bg-light' }}">
                    {{ $borrow->isOverdue() ? 'Terlambat' : ucfirst($borrow->status) }}
                </span>
            </div>

            <dl class="row mb-0">
                <dt class="col-sm-3">Kategori</dt><dd class="col-sm-9">{{ $borrow->item->category->name }}</dd>
                <dt class="col-sm-3">Pemilik</dt>
                <dd class="col-sm-9"><a href="{{ route('admin.users.show', $borrow->item->user) }}">{{ $borrow->item->user->name }}</a></dd>
                <dt class="col-sm-3">Peminjam</dt>
                <dd class="col-sm-9"><a href="{{ route('admin.users.show', $borrow->borrower) }}">{{ $borrow->borrower->name }}</a></dd>
                <dt class="col-sm-3">Periode</dt>
                <dd class="col-sm-9">{{ $borrow->start_date->format('d M Y') }} – {{ $borrow->end_date->format('d M Y') }} ({{ $borrow->days }} hari)</dd>
                <dt class="col-sm-3">Sewa / Deposit</dt>
                <dd class="col-sm-9">{{ \App\Models\Item::rupiah($borrow->total_price) }} / {{ \App\Models\Item::rupiah($borrow->deposit) }}</dd>
                <dt class="col-sm-3">Dibuat</dt><dd class="col-sm-9">{{ $borrow->created_at->format('d M Y H:i') }}</dd>
            </dl>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card h-100"><div class="card-body">
                <h2 class="h6 fw-semibold mb-3">Transaksi</h2>
                @forelse ($borrow->transactions as $trx)
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <div>
                            <div class="fw-semibold">{{ $trx->typeLabel() }} · {{ $trx->user->name }}</div>
                            <div class="small text-muted">{{ $trx->created_at->format('d M Y H:i') }}</div>
                        </div>
                        <div class="fw-semibold {{ $trx->isIncome() ? 'text-primary' : 'text-danger' }}">{{ $trx->amountLabel() }}</div>
                    </div>
                @empty
                    <p class="text-muted mb-0">Belum ada transaksi (dibuat saat barang diserahkan).</p>
                @endforelse
            </div></div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100"><div class="card-body">
                <h2 class="h6 fw-semibold mb-3">Review</h2>
                @forelse ($borrow->reviews as $review)
                    <div class="border-bottom py-2">
                        <div class="d-flex justify-content-between">
                            <span class="fw-semibold">{{ $review->reviewer->name }}</span>
                            <span class="text-warning">{{ str_repeat('★', $review->rating) }}</span>
                        </div>
                        @if ($review->comment) <div class="small text-muted">{{ $review->comment }}</div> @endif
                    </div>
                @empty
                    <p class="text-muted mb-0">Belum ada review.</p>
                @endforelse
            </div></div>
        </div>
    </div>
@endsection