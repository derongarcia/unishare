<x-layouts.user title="Item Details" active="borrowing">
    @push('styles')
        @vite('resources/css/pages/borrowing.css')
    @endpush

    <div class="item-detail-page">
        <div class="item-detail-header">
            <h1>Item Details</h1>
            <p>Review the item, owner, price, and borrowing terms.</p>
        </div>

        <div class="item-detail-content">
            <div class="item-detail-image">
                @if (!empty($item['image']))
                    <img
                        src="{{ $item['image'] }}"
                        alt="{{ $item['name'] }}"
                    >
                @else
                    <span>ITEM PHOTO</span>
                @endif
            </div>

            <div class="item-detail-info">
                <h2>{{ $item['name'] }}</h2>

                <p class="item-detail-owner">
                    Owned by {{ $item['owner'] }}
                </p>

                <p class="item-detail-price">
                    {{ $item['price'] }} <span>/ day</span>
                </p>

                <div class="item-detail-meta">
                    <p>
                        <span>Deposit</span>
                        <strong>{{ $item['deposit'] }}</strong>
                    </p>

                    <p>
                        <span>Condition</span>
                        <strong>{{ $item['condition'] }}</strong>
                    </p>

                    <p>
                        <span>Availability</span>
                        <strong>{{ $item['availability'] }}</strong>
                    </p>
                </div>

                <button
                    type="button"
                    class="item-request-button"
                    @disabled(strtolower($item['availability']) !== 'available')
                >
                    Request to Borrow
                </button>
            </div>
        </div>

        <section class="item-description-section">
            <h2>Description</h2>

            <div class="item-description-card">
                <p class="item-description-text">
                    {{ $item['description'] }}
                </p>

                <p class="item-description-rules">
                    {{ $item['rules'] }}
                </p>
            </div>
        </section>
    </div>
</x-layouts.user>