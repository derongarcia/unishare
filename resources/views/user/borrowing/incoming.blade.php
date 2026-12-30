<x-layouts.user title="Incoming Requests" active="borrowing">
    @push('styles')
        @vite('resources/css/pages/borrowing.css')
    @endpush

    <div class="my-borrowings-page">
        <div class="my-borrowings-header">
            <div>
                <h1>Incoming Borrowing Requests</h1>
                <p>Request dari mahasiswa lain untuk barang milikmu.</p>
            </div>
            <a href="{{ route('borrowing.index') }}" class="my-borrowings-browse">Back to Items</a>
        </div>

        @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if (session('error'))   <div class="alert alert-danger">{{ session('error') }}</div> @endif

        @forelse ($borrows as $borrow)
            <div class="my-borrowing-card">
                <div class="my-borrowing-card-header">
                    <div>
                        <h2>{{ $borrow->item->name }}</h2>
                        <p>
                            Peminjam:
                            <a href="{{ route('users.show', $borrow->borrower) }}">{{ $borrow->borrower->name }}</a>
                            · {{ $borrow->start_date->format('d M') }} – {{ $borrow->end_date->format('d M Y') }} ({{ $borrow->days }} hari)
                        </p>
                    </div>
                    <span class="my-borrowing-status {{ $borrow->status }}">{{ ucfirst($borrow->status) }}</span>
                </div>

                <div class="my-borrowing-info">
                    <div class="my-borrowing-info-item">
                        <span>Sewa</span>
                        <strong>{{ \App\Models\Item::rupiah($borrow->total_price) }}</strong>
                    </div>
                    <div class="my-borrowing-info-item">
                        <span>Deposit</span>
                        <strong>{{ \App\Models\Item::rupiah($borrow->deposit) }}</strong>
                    </div>
                </div>

                @if ($borrow->isOverdue())
                    <div class="alert alert-warning my-2">Peminjam terlambat mengembalikan.</div>
                @endif

                <div class="my-borrowing-card-footer">
                    @include('user.borrowing.actions', ['borrow' => $borrow])
                    @include('user.borrowing.review', ['borrow' => $borrow, 'target' => $borrow->borrower->name])
                </div>
            </div>
        @empty
            <div class="my-borrowings-empty">
                <h2>Belum ada request masuk</h2>
                <p>Request untuk barang milikmu akan muncul di sini.</p>
            </div>
        @endforelse
    </div>
</x-layouts.user>