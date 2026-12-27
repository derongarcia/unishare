<x-layouts.user title="List an Item" active="borrowing">
    @push('styles')
        @vite('resources/css/pages/borrowing.css')
    @endpush

    <div class="borrowing-create-page">
        <a href="{{ route('borrowing.index') }}"
                class="borrowing-back-button">
                Back to Item List
        </a>

        <div class="borrowing-create-header">
            <h1>List an Item</h1>
            <p>Add an item that other students can borrow.</p>
        </div>

        <div class="borrowing-create-card">
            <form action="#" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="borrowing-create-layout">
                    <div class="borrowing-photo-section">
                        <label for="itemPhoto" class="borrowing-photo-upload">
                            <img
                                id="photoPreview"
                                src=""
                                alt="Item preview"
                                style="display: none;"
                            >

                            <span id="photoPlaceholder">
                                + Add Photo
                            </span>
                        </label>

                        <input
                            type="file"
                            id="itemPhoto"
                            name="photo"
                            accept="image/*"
                            hidden
                        >
                    </div>

                    <div class="borrowing-form-fields">
                        <div class="borrowing-form-grid">
                            <div class="borrowing-form-group">
                                <label for="itemName">Item Name</label>
                                <input
                                    type="text"
                                    id="itemName"
                                    name="item_name"
                                    placeholder="e.g. DSLR Camera"
                                >
                            </div>

                            <div class="borrowing-form-group">
                                <label for="category">Category</label>
                                <input
                                    type="text"
                                    id="category"
                                    name="category"
                                    placeholder="Electronics / Books / Tools"
                                >
                            </div>

                            <div class="borrowing-form-group">
                                <label for="condition">Condition</label>
                                <input
                                    type="text"
                                    id="condition"
                                    name="condition"
                                    placeholder="Like new / Good / Fair"
                                >
                            </div>

                            <div class="borrowing-form-group">
                                <label for="price">Price per Day</label>
                                <input
                                    type="number"
                                    id="price"
                                    name="price"
                                    placeholder="Rp 30.000"
                                    min="0"
                                >
                            </div>

                            <div class="borrowing-form-group">
                                <label for="deposit">Deposit</label>
                                <input
                                    type="number"
                                    id="deposit"
                                    name="deposit"
                                    placeholder="Rp 100.000"
                                    min="0"
                                >
                            </div>

                            <div class="borrowing-form-group">
                                <label for="availability">Availability</label>
                                <input
                                    type="text"
                                    id="availability"
                                    name="availability"
                                    placeholder="Available from - until"
                                >
                            </div>
                        </div>

                        <div class="borrowing-form-group borrowing-description-group">
                            <label for="description">Item Description</label>

                            <textarea
                                id="description"
                                name="description"
                                placeholder="Condition, rules, and what is included."
                            ></textarea>
                        </div>
                    </div>
                </div>

                <div class="borrowing-create-actions">
                    <a href="{{ route('borrowing.index') }}"
                       class="borrowing-cancel-button">
                        Cancel
                    </a>

                    <button type="button" class="borrowing-publish-button">
                        Publish Item
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        @vite('resources/js/pages/borrowing-create.js')
    @endpush

</x-layouts.user>