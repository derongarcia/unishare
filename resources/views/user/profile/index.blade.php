<x-layouts.user title="Profile" active="profile">
    @push('styles')
        @vite('resources/css/pages/profile.css')
    @endpush

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    {{-- ===== Header profil ===== --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4 d-flex flex-column flex-md-row align-items-md-center gap-4">
            @if ($user->profile?->photo)
                <img src="{{ asset('storage/' . $user->profile->photo) }}" alt="Foto {{ $user->name }}" class="profile-photo">
            @else
                <div class="profile-photo profile-photo-empty">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
            @endif

            <div class="flex-grow-1">
                <h1 class="h4 fw-bold mb-1">{{ $user->name }}</h1>
                <div class="text-secondary mb-2">
                    {{ $user->profile?->faculty ?? 'Fakultas belum diisi' }}
                    @if ($user->profile?->study_program) · {{ $user->profile->study_program }} @endif
                </div>
                <p class="mb-0">{{ $user->profile?->bio ?? 'Belum ada bio.' }}</p>
            </div>

            <div class="text-center">
                <div class="h3 fw-bold mb-0">
                    {{ $averageRating ? number_format($averageRating, 1) : '0.0' }} <span class="text-warning">★</span>
                </div>
                <small class="text-secondary">{{ $totalReviews }} review</small>
            </div>

            @if ($isOwner)
                <a href="{{ route('profile.edit') }}" class="btn btn-primary">Edit Profile</a>
            @endif
        </div>
    </div>

    <div class="row g-4">
        {{-- ===== Skill ditawarkan ===== --}}
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Skill yang Ditawarkan</h5>
                    @forelse ($skills as $skill)
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span>{{ $skill->skill_name }}</span>
                            <span class="badge text-bg-light">{{ ucfirst($skill->experience_level) }}</span>
                        </div>
                    @empty
                        <p class="text-secondary mb-0">Belum ada skill.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ===== Skill ingin dipelajari ===== --}}
        <div class="col-12 col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Ingin Dipelajari</h5>
                    @forelse ($skillsToLearn as $learn)
                        <span class="badge rounded-pill text-bg-success me-1 mb-1">{{ $learn }}</span>
                    @empty
                        <p class="text-secondary mb-0">Belum ada.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ===== Barang ===== --}}
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Barang yang Dipinjamkan</h5>
                    <p class="text-secondary mb-0">Fitur peminjaman barang akan tersedia segera.</p>
                </div>
            </div>
        </div>

        {{-- ===== Review ===== --}}
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Review dari Mahasiswa Lain</h5>
                    @forelse ($reviews as $review)
                        <div class="border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('users.show', $review->reviewer) }}" class="fw-semibold text-decoration-none">
                                    {{ $review->reviewer->name }}
                                </a>
                                <span>
                                    <span class="badge text-bg-light">{{ $review instanceof \App\Models\BorrowReview ? 'Peminjaman' : 'Skill' }}</span>
                                    <span class="text-warning">{{ str_repeat('★', $review->rating) }}</span>
                                </span>
                            </div>
                            @if ($review->comment)
                                <p class="text-secondary mt-2 mb-1">{{ $review->comment }}</p>
                            @endif
                            <small class="text-muted">{{ $review->created_at->format('d M Y') }}</small>
                        </div>
                    @empty
                        <p class="text-secondary mb-0">Belum ada review. Selesaikan skill exchange untuk mendapat review pertama!</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-layouts.user>