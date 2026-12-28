<x-layouts.user title="My Borrowings" active="borrowing">

    @push('styles')
        @vite('resources/css/pages/borrowing.css')
    @endpush

    <div class="my-borrowings-page">

        <div class="my-borrowings-header">
            <div>
                <h1>My Borrowing Requests</h1>
                <p>Track your borrowing requests and their current status.</p>
            </div>

            <a href="{{ route('borrowing.index') }}" class="borrowing-back-button">
                Browse Items
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @forelse ($myRequests as $request)

            <div class="my-borrowing-card">

                <div class="my-borrowing-top">
                    <div>
                        <h2>{{ $request['item'] }}</h2>
                        <small>
                            Requested on {{ $request['requested_at'] }}
                        </small>
                    </div>

                    <span class="my-borrowing-status
                        {{ strtolower($request['status']) }}">
                        {{ $request['status'] }}
                    </span>
                </div>

                <div class="my-borrowing-details">

                    <div>
                        <span>Borrowing Period</span>
                        <strong>{{ $request['borrow_period'] }}</strong>
                    </div>

                    <div>
                        <span>Rental Price</span>
                        <strong>{{ $request['item_price'] }}</strong>
                    </div>

                    <div>
                        <span>Deposit</span>
                        <strong>{{ $request['deposit'] }}</strong>
                    </div>

                    <div>
                        <span>Estimated Total</span>
                        <strong>{{ $request['total_estimate'] }}</strong>
                    </div>

                </div>

                <div class="my-borrowing-footer">
                    <a href="{{ route('borrowing.show', $request['item_id']) }}">
                        View Item Details
                    </a>
                </div>

            </div>

        @empty

            <div class="my-borrowings-empty">
                <h2>No Borrowing Requests Yet</h2>
                <p>
                    You haven't submitted any borrowing requests.
                    Browse available items and start borrowing!
                </p>

                <a href="{{ route('borrowing.index') }}"
                   class="borrowing-back-button">
                    Browse Items
                </a>
            </div>

        @endforelse

    </div>

</x-layouts.user>