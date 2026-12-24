<x-layouts.user title="Skill Exchange" active="skills">
    @push('styles')
        @vite('resources/css/pages/profile.css')
    @endpush

    @push('scripts')
        @vite('resources/js/pages/profile.js')
    @endpush

    {{-- Mulai coding halaman profile di sini --}}
    <h1>profile</h1>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Skill Exchange Reputation</h5>

            <div class="d-flex align-items-center gap-3 mb-3">

                <div>
                    <h2 class="fw-bold mb-0">
                        {{ $averageRating ? number_format($averageRating, 1) : '0.0' }}
                        ⭐
                    </h2>

                    <small class="text-secondary">
                        Average Rating
                    </small>
                </div>

                <div>
                    <h2 class="fw-bold mb-0">
                        {{ $totalReviews }}
                    </h2>

                    <small class="text-secondary">
                        Total Reviews
                    </small>
                </div>

            </div>

        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Reviews from Other Students</h5>

            @forelse ($reviews as $review)

                <div class="border-bottom pb-3 mb-3">

                    <div class="d-flex justify-content-between">

                        <strong>
                            {{ $review->reviewer->name }}
                        </strong>

                        <span class="text-warning">
                            {{ str_repeat('⭐', $review->rating) }}
                        </span>

                    </div>

                    @if ($review->comment)
                        <p class="text-secondary mt-2 mb-1">
                            {{ $review->comment }}
                        </p>
                    @endif

                    <small class="text-muted">
                        {{ $review->created_at->format('d M Y') }}
                    </small>

                </div>

            @empty

                <p class="text-secondary mb-0">
                    No reviews yet. Complete a skill exchange to receive your first review!
                </p>

            @endforelse

        </div>
    </div>

</x-layouts.user>
