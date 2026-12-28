
<x-layouts.user title="Borrow Request" active="borrowing">

    @push('styles')
        @vite('resources/css/pages/borrowing.css')
    @endpush

    <div class="borrow-request-page">

        <a href="{{ route('borrowing.show', $id) }}"
           class="borrowing-back-button">
            Back to Item Details
        </a>

        <div class="borrow-request-header">
            <h1>Submit Borrowing Request</h1>
            <p>Review your borrowing details before submitting your request.</p>
        </div>

        <div class="request-details-card">
            <h2>Item Information</h2>

            <div class="request-detail-row">
                <span>Item</span>
                <strong>{{ $item['name'] }}</strong>
            </div>

            <div class="request-detail-row">
                <span>Owner</span>
                <strong>{{ $item['owner'] }}</strong>
            </div>

            <div class="request-detail-row">
                <span>Rental Price</span>
                <strong>{{ $item['price'] }} / day</strong>
            </div>

            <div class="request-detail-row">
                <span>Deposit</span>
                <strong>{{ $item['deposit'] }}</strong>
            </div>
        </div>

        <div class="borrow-period-card">
            <h2>Borrowing Period</h2>

            <form action="{{ route('borrowing.submit', $id) }}"
                  method="POST"
                  class="borrow-period-form">

                @csrf

                <div class="borrow-date-grid">

                    <div class="borrow-date-group">
                        <label for="borrow_start">Start Date</label>

                        <input
                            type="date"
                            id="borrow_start"
                            name="borrow_start"
                            min="{{ date('Y-m-d') }}"
                            value="{{ old('borrow_start') }}"
                            required
                        >

                        @error('borrow_start')
                            <small class="borrow-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="borrow-date-group">
                        <label for="borrow_end">End Date</label>

                        <input
                            type="date"
                            id="borrow_end"
                            name="borrow_end"
                            min="{{ date('Y-m-d') }}"
                            value="{{ old('borrow_end') }}"
                            required
                        >

                        @error('borrow_end')
                            <small class="borrow-error">{{ $message }}</small>
                        @enderror
                    </div>

                </div>

                <button type="submit" class="borrow-submit-button">
                    Submit Borrowing Request
                </button>

            </form>
        </div>

    </div>

</x-layouts.user>