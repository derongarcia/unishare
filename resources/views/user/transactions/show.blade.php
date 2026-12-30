<x-layouts.user title="Detail Transaksi" active="transactions">
    @php $borrow = $transaction->borrowRequest; @endphp

    <a href="{{ route('transactions.index') }}" class="btn btn-link px-0 mb-3">&larr; Kembali</a>

    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <span class="badge text-bg-light mb-2">{{ $transaction->typeLabel() }}</span>
                    <h1 class="h5 fw-bold mb-0">{{ $transaction->description }}</h1>
                </div>
                <div class="fs-4 fw-bold {{ $transaction->isIncome() ? 'text-primary' : 'text-danger' }}">
                    {{ $transaction->amountLabel() }}
                </div>
            </div>

            <dl class="row mb-0">
                <dt class="col-sm-4">Tanggal</dt>
                <dd class="col-sm-8">{{ $transaction->created_at->format('d M Y, H:i') }}</dd>

                <dt class="col-sm-4">No. Transaksi</dt>
                <dd class="col-sm-8">#{{ $transaction->id }}</dd>

                @if ($borrow)
                    <dt class="col-sm-4">Barang</dt>
                    <dd class="col-sm-8">
                        <a href="{{ route('borrowing.show', $borrow->item) }}">{{ $borrow->item->name }}</a>
                    </dd>

                    <dt class="col-sm-4">Pemilik / Peminjam</dt>
                    <dd class="col-sm-8">{{ $borrow->item->user->name }} / {{ $borrow->borrower->name }}</dd>

                    <dt class="col-sm-4">Periode</dt>
                    <dd class="col-sm-8">
                        {{ $borrow->start_date->format('d M Y') }} – {{ $borrow->end_date->format('d M Y') }}
                        ({{ $borrow->days }} hari)
                    </dd>

                    <dt class="col-sm-4">Sewa / Deposit</dt>
                    <dd class="col-sm-8">
                        {{ \App\Models\Item::rupiah($borrow->total_price) }} / {{ \App\Models\Item::rupiah($borrow->deposit) }}
                    </dd>

                    <dt class="col-sm-4">Status Peminjaman</dt>
                    <dd class="col-sm-8">{{ ucfirst($borrow->status) }}</dd>
                @endif
            </dl>
        </div>
    </div>
</x-layouts.user>