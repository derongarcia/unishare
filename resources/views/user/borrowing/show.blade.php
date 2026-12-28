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
                    <img
                        src="{{ asset('images/' . $item['image']) }}"
                        alt="{{ $item['name'] }}"
                    >
                </div>

                <div class="borrowing-detail-info">
                    <h2>{{ $item['name'] }}</h2>

                    <p class="borrowing-detail-owner">
                        Owned by {{ $item['owner'] }}
                    </p>

                    <h3>{{ $item['price'] }} / day</h3>

                    <div class="borrowing-detail-meta">
                        <p>Deposit <span>{{ $item['deposit'] }}</span></p>
                        <p>Condition <span>{{ $item['condition'] }}</span></p>
                        <p>Availability
                            <span>{{ $item['availability'] }}</span>
                        </p>
                    </div>

                    @if (strtolower($item['availability']) === 'available')
                        <a href="{{ route('borrowing.request', ['id' => $id]) }}"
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
                    <p>{{ $item['description'] }}</p>
                    <small>Borrowing rules: {{ $item['rules'] }}</small>
                </div>
            </div>

        </div>
    </div>
</x-layouts.user>