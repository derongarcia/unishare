<x-layouts.user title="Submit Borrowing Request" active="borrowing">
    @push('styles')
        @vite('resources/css/pages/borrowing.css')
    @endpush

    <div class="borrow-submit-page">

        <a href="{{ route('borrowing.show', $item) }}" class="borrowing-back-button">
            Back to Item Details
        </a>

        <div class="borrow-submit-header">
            <h1>Submit Borrowing Request</h1>
            <p>Review your borrowing details before submitting your request.</p>
        </div>

        <form action="{{ route('borrowing.submit', $item) }}" method="POST" class="borrow-submit-form">
            @csrf

            <section class="borrow-submit-card">
                <h2>Item Information</h2>

                <div class="borrow-submit-row">
                    <span>Item</span>
                    <strong>{{ $item->name }}</strong>
                </div>

                <div class="borrow-submit-row">
                    <span>Owner</span>
                    <strong>{{ $item->user->name }}</strong>
                </div>

                <div class="borrow-submit-row">
                    <span>Rental Price</span>
                    <strong>{{ $item->priceLabel() }}</strong>
                </div>

                <div class="borrow-submit-row">
                    <span>Deposit</span>
                    <strong>{{ $item->depositLabel() }}</strong>
                </div>
            </section>

            <section class="borrow-submit-card borrow-period-card">
                <h2>Borrowing Period</h2>

                <div class="borrow-submit-date-grid">
                    <div class="borrow-submit-field">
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
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="borrow-submit-field">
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
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="borrow-submit-button">
                    Submit Borrowing Request
                </button>
            </section>
        </form>
    </div>
</x-layouts.user>