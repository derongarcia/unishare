<x-layouts.user title="Item Details" active="borrowing">
    @push('styles')
        @vite('resources/css/pages/borrowing.css')
    @endpush

    <div class="borrowing-detail-page">
        <div class="borrowing-detail-back">
            <a href="{{ route('borrowing.index') }}"
                class="borrowing-back-button">
                Back to Item List
            </a>
        </div>

        <div class="borrowing-detail-heading">
            <h1>Item Details</h1>
            <p>Review the item, owner, price, and borrowing terms.</p>
        </div>

        <div class="borrowing-detail-content">

            <div class="borrowing-detail-top">

                <div class="borrowing-detail-image">
                    @if ($item->photo)
                        <img
                            src="{{ asset('storage/' . $item->photo) }}"
                            alt="{{ $item->name }}"
                        >
                    @endif
                </div>

                <div class="borrowing-detail-info">
                    <h2>{{ $item->name }}</h2>

                    <p class="borrowing-detail-owner">
                        Owned by
                        <a href="{{ route('users.show', $item->user) }}">{{ $item->user->name }}</a>
                        · {{ $item->category->name }}
                    </p>

                    <h3>{{ $item->priceLabel() }}</h3>

                    <div class="borrowing-detail-meta">
                        <p>Deposit <span>{{ $item->depositLabel() }}</span></p>
                        <p>Condition <span>{{ ucfirst($item->condition) }}</span></p>
                        <p>Availability
                            <span>{{ $item->isBooked() ? 'Booked' : ($item->is_available ? 'Available' : 'Not available') }}</span>
                        </p>
                    </div>

                    @if ($isOwner)
                        <a href="{{ route('borrowing.edit', $item) }}"
                           class="item-request-button">
                            Edit Item
                        </a>
                    @elseif ($item->is_available && ! $item->isBooked())
                        <a href="{{ route('borrowing.request', $item) }}"
                           class="item-request-button">
                            Request to Borrow
                        </a>
                    @else
                        <button type="button" class="item-request-button" disabled>
                            Request to Borrow
                        </button>
                    @endif
                </div>

            </div>

            <div class="borrowing-detail-description">
                <h3>Description</h3>

                <div class="borrowing-description-box">
                    <p>{{ $item->description }}</p>
                    <small>Borrowing rules: {{ $item->rules ?? '-' }}</small>
                </div>
            </div>

        </div>
    </div>
</x-layouts.user>