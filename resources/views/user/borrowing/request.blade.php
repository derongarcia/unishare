<x-layouts.user title="Borrow Request" active="borrowing">
    @push('styles')
    @vite('resources/css/pages/borrowing.css')
    @endpush

    <div class="borrow-request-page">

        <a href="{{ route('borrowing.index') }}"
                class="borrowing-back-button">
                Back to Item List
        </a>

        <div class="borrow-request-header">
            <h1>Borrow Request</h1>
            <p>Review the borrowing request and decide whether to accept or reject it.</p>
        </div>

        <div class="borrow-request-summary">
            <div class="borrow-request-user">
                <div class="borrow-request-avatar">
                    {{ strtoupper(substr($borrowRequest['user'], 0, 1)) }}
                </div>

                <div>
                    <h2>{{ $borrowRequest['user'] }}</h2>
                    <p>Requested to borrow {{ $borrowRequest['item'] }}</p>
                </div>
            </div>

            <div class="borrow-request-status">
                <span>{{ $borrowRequest['status'] }}</span>
                <small>Requested on {{ $borrowRequest['requested_at'] }}</small>
            </div>
        </div>

        <div class="borrow-request-grid">
            <div class="request-details-card">
                <h2>Request Details</h2>

                <div class="request-detail-row">
                    <span>Item</span>
                    <strong>{{ $borrowRequest['item'] }}</strong>
                </div>

                <div class="request-detail-row">
                    <span>Borrow Period</span>
                    <strong>{{ $borrowRequest['borrow_period'] }}</strong>
                </div>

                <div class="request-detail-row">
                    <span>Item Price</span>
                    <strong>{{ $borrowRequest['item_price'] }}</strong>
                </div>

                <div class="request-detail-row">
                    <span>Deposit</span>
                    <strong>{{ $borrowRequest['deposit'] }}</strong>
                </div>

                <div class="request-detail-total">
                    <span>Total Estimate</span>
                    <strong>{{ $borrowRequest['total_estimate'] }}</strong>
                </div>
            </div>

            <div class="request-decision-card">
                <h2>Decision</h2>
                <p>Choose how you want to respond to this borrowing request.</p>

                <button type="button" class="request-accept-button">
                    Accept Request
                </button>

                <button type="button" class="request-reject-button">
                    Reject Request
                </button>
            </div>
        </div>
    </div>
</x-layouts.user>