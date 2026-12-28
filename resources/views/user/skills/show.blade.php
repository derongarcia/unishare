<x-layouts.user title="{{ $skill->skill_name }}" active="skills">
    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if (session('error'))   <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <a href="{{ route('skills.index') }}" class="btn btn-link px-0 mb-3">← Kembali ke Skill Exchange</a>

    <div class="row g-4">
        {{-- ===== Detail skill ===== --}}
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <span class="badge text-bg-light mb-2">{{ ucfirst($skill->category) }}</span>
                    <h1 class="h4 fw-bold">{{ $skill->skill_name }}</h1>

                    <dl class="row mb-0">
                        <dt class="col-sm-4">Level</dt>
                        <dd class="col-sm-8">{{ ucfirst($skill->experience_level) }}</dd>

                        <dt class="col-sm-4">Ingin dipelajari</dt>
                        <dd class="col-sm-8">{{ $skill->skill_to_learn ?: '-' }}</dd>

                        <dt class="col-sm-4">Metode</dt>
                        <dd class="col-sm-8">{{ $skill->learning_method ? ucfirst(str_replace('_', ' ', $skill->learning_method)) : '-' }}</dd>

                        <dt class="col-sm-4">Ketersediaan</dt>
                        <dd class="col-sm-8">{{ $skill->availability ? implode(', ', array_map('ucfirst', $skill->availability)) : '-' }}</dd>

                        <dt class="col-sm-4">Deskripsi</dt>
                        <dd class="col-sm-8">{{ $skill->description ?: '-' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        {{-- ===== Pemilik + aksi ===== --}}
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4 text-center">
                    <h2 class="h6 fw-bold mb-1">{{ $owner->name }}</h2>
                    <div class="text-secondary small mb-2">{{ $owner->profile?->faculty ?? 'Fakultas belum diisi' }}</div>
                    <div class="mb-3">
                        {{ $averageRating ? number_format($averageRating, 1) : '0.0' }} <span class="text-warning">★</span>
                        <small class="text-secondary">({{ $totalReviews }} review)</small>
                    </div>
                    <a href="{{ route('users.show', $owner) }}" class="btn btn-outline-success btn-sm">Lihat Profil</a>
                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    @if ($isOwner)
                        <p class="text-secondary mb-2">Ini skill kamu.</p>
                        <a href="{{ route('skills.edit', $skill) }}" class="btn btn-outline-primary w-100">Edit Skill</a>
                    @elseif ($alreadyRequested)
                        <p class="text-secondary mb-0">Request kamu untuk skill ini masih menunggu jawaban.</p>
                    @else
                        <form method="POST" action="{{ route('skills.request', $skill) }}">
                            @csrf
                            <label class="form-label">Pesan untuk {{ $owner->name }} (opsional)</label>
                            <textarea name="message" rows="3" maxlength="1000"
                                      class="form-control mb-3 @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                            @error('message') <div class="invalid-feedback d-block mb-2">{{ $message }}</div> @enderror
                            <button type="submit" class="btn btn-success w-100">Kirim Request</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-layouts.user>