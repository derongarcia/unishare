<x-layouts.user title="Borrowing" active="borrowing">
    @push('styles')
        @vite('resources/css/pages/borrowing.css')
    @endpush

    @push('scripts')
        @vite('resources/js/pages/borrowing.js')
    @endpush

    <div class="borrowing-page">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Browse & Borrow Items</h1>
                <p class="text-body-secondary mb-0">
                    Find useful items from your campus community.
                </p>
            </div>

            <a href="{{ route('borrowing.create') }}"
                class="btn btn-success text-decoration-none">
                + List an Item
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- Form GET: nilai filter dikirim lewat URL, mis. /borrowing?search=kamera --}}
        <form method="GET" action="{{ route('borrowing.index') }}" class="borrowing-filters mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-12 col-lg">
                    <input
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        class="form-control"
                        placeholder="Search cameras, books, laptops..."
                        aria-label="Search items"
                    >
                </div>

                <div class="col-6 col-lg-auto">
                    <select name="category" class="form-select" aria-label="Category">
                        <option value="">All Categories</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-6 col-lg-auto">
                    <select name="availability" class="form-select" aria-label="Availability">
                        <option value="">All Status</option>
                        <option value="available" @selected(request('availability') === 'available')>Available</option>
                        <option value="unavailable" @selected(request('availability') === 'unavailable')>Not available</option>
                    </select>
                </div>

                <div class="col-6 col-lg-2">
                    <input type="number" name="max_price" min="0" value="{{ request('max_price') }}" placeholder="Max price / day" class="form-control" aria-label="Max price per day">
                </div>

                <div class="col-6 col-lg-auto">
                    <button type="submit" class="btn btn-success w-100">Filter</button>
                </div>
            </div>
        </form>

        <section class="mb-4">
            <h2 class="h5 fw-bold mb-3">Recommended Items</h2>
            <p class="text-body-secondary small mb-3">
                Borrow from students instead of buying for one-time use.
            </p>

<div class="row g-3">
    @forelse ($items as $item)
        <div class="col-12 col-sm-6 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                @if ($item->photo)
                    <img src="{{ asset('storage/' . $item->photo) }}" alt="{{ $item->name }}" class="card-img-top" style="height:180px;object-fit:cover">
                @endif
                <div class="card-body">
                    <span class="badge text-bg-light mb-2">{{ $item->category->name }}</span>
                    <h3 class="h6 fw-bold mb-1">{{ $item->name }}</h3>
                    <div class="small text-secondary mb-2">oleh {{ $item->user->name }}</div>
                    <div class="fw-semibold">{{ $item->priceLabel() }}</div>
                    <div class="small text-secondary">Deposit: {{ $item->depositLabel() }}</div>
                </div>
                <div class="card-footer bg-transparent border-0 d-flex justify-content-between align-items-center">
                    @if ($item->is_booked)
                        <span class="badge text-bg-warning">Booked</span>
                    @elseif ($item->is_available)
                        <span class="badge text-bg-success">Available</span>
                    @else
                        <span class="badge text-bg-secondary">Not available</span>
                    @endif
                    <a href="{{ route('borrowing.show', $item) }}" class="btn btn-success btn-sm">Detail</a>
                </div>
            </div>
        </div>
    @empty
        <p class="text-secondary">Tidak ada barang yang cocok.</p>
    @endforelse
</div>

<div class="mt-3">{{ $items->links('pagination::bootstrap-5') }}</div>

            <div class="row mt-4">
                <div class="col-12 col-xl-4 ms-xl-auto">
                    <section class="card borrowing-active-card">
                        <div class="card-body">
                            <h2 class="h6 fw-bold mb-1">
                                My Borrowing Requests
                            </h2>

                            <p class="text-body-secondary small mb-2">
                                {{ $activeBorrowings }} ongoing borrowing requests
                            </p>

                           <a href="{{ route('borrowing.my') }}" class="btn btn-sm borrowing-active-button w-100 mb-2">
                                View my requests
                            </a>
                            <a href="{{ route('borrowing.incoming') }}" class="btn btn-sm btn-outline-success w-100">
                                Incoming requests ({{ $incomingCount }} pending)
                            </a>
                        </div>
                    </section>
                </div>
            </div>

        </section>

        {{-- ===== Barang milik user yang login ===== --}}
        <section class="mt-5">
            <h2 class="h5 fw-bold mb-3">My Items</h2>
            @forelse ($myItems as $myItem)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <div>
                        <a href="{{ route('borrowing.show', $myItem) }}" class="text-decoration-none fw-semibold">{{ $myItem->name }}</a>
                        <div class="small text-secondary">{{ $myItem->priceLabel() }}</div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('borrowing.edit', $myItem) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                        <form method="POST" action="{{ route('borrowing.destroy', $myItem) }}" onsubmit="return confirm('Hapus barang ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-secondary">You have not listed any items yet. <a href="{{ route('borrowing.create') }}">List one now</a></p>
            @endforelse
        </section>
    </div>
</x-layouts.user>