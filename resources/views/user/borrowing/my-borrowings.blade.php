<x-layouts.user title="My Borrowing Requests" active="borrowing">
    @push('styles')
        @vite('resources/css/pages/borrowing.css')
    @endpush

    <div class="my-borrowings-page">

        <div class="my-borrowings-header">
            <div>
                <h1>My Borrowing Requests</h1>
                <p>Track your borrowing requests and their current status.</p>
            </div>

            <a href="{{ route('borrowing.index') }}" class="my-borrowings-browse">
                Browse Items
            </a>
        </div>

@if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @forelse ($borrows as $borrow)
            <div class="my-borrowing-card">

                <div class="my-borrowing-card-header">
                    <div>
                        <h2>{{ $borrow->item->name }}</h2>
                        <p>Pemilik: {{ $borrow->item->user->name }} · Diajukan {{ $borrow->created_at->format('d M Y') }}</p>
                    </div>

                    <span class="my-borrowing-status {{ $borrow->status }}">
                        {{ ucfirst($borrow->status) }}
                    </span>
                </div>

                <div class="my-borrowing-info">
                    <div class="my-borrowing-info-item">
                        <span>Borrowing Period</span>
                        <strong>{{ $borrow->start_date->format('d M') }} – {{ $borrow->end_date->format('d M Y') }} ({{ $borrow->days }} hari)</strong>
                    </div>

                    <div class="my-borrowing-info-item">
                        <span>Rental Price</span>
                        <strong>{{ \App\Models\Item::rupiah($borrow->price_per_day) }} / hari</strong>
                    </div>

                    <div class="my-borrowing-info-item">
                        <span>Deposit</span>
                        <strong>{{ \App\Models\Item::rupiah($borrow->deposit) }}</strong>
                    </div>

                    <div class="my-borrowing-info-item">
                        <span>Estimated Total</span>
                        <strong class="my-borrowing-total">{{ \App\Models\Item::rupiah($borrow->totalWithDeposit()) }}</strong>
                    </div>
                </div>

                @if ($borrow->isOverdue())
                    <div class="alert alert-warning my-2">Sudah lewat batas pengembalian ({{ $borrow->end_date->format('d M Y') }}). Segera kembalikan barang.</div>
                @endif

                <div class="my-borrowing-card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <a href="{{ route('borrowing.show', $borrow->item) }}">View Item Details</a>
                    @include('user.borrowing.actions', ['borrow' => $borrow])
                    @include('user.borrowing.review', ['borrow' => $borrow, 'target' => $borrow->item->user->name])
                </div>

            </div>
        @empty
            <div class="my-borrowings-empty">
                <h2>No Borrowing Requests Yet</h2>
                <p>You haven't submitted any borrowing requests. Browse available items and start borrowing!</p>

                <a href="{{ route('borrowing.index') }}" class="my-borrowings-browse">
                    Browse Items
                </a>
            </div>
        @endforelse

    </div>
</x-layouts.user>