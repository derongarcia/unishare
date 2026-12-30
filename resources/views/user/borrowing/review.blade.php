@if ($borrow->status === 'completed')
    @php $myReview = $borrow->reviewBy(auth()->user()); @endphp

    <div class="mt-3 pt-3 border-top">
        @if ($myReview)
            <div class="small text-secondary">
                Review kamu untuk {{ $target }}:
                <span class="text-warning">{{ str_repeat('★', $myReview->rating) }}</span>
                @if ($myReview->comment) — "{{ $myReview->comment }}" @endif
            </div>
        @else
            <form method="POST" action="{{ route('borrow-reviews.store', $borrow) }}">
                @csrf
                <label class="form-label small fw-semibold">Beri rating untuk {{ $target }}</label>
                <div class="d-flex flex-wrap gap-2">
                    <select name="rating" class="form-select form-select-sm w-auto" required>
                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}">{{ $i }} ★</option>
                        @endfor
                    </select>
                    <input type="text" name="comment" maxlength="1000" class="form-control form-control-sm"
                           style="max-width: 320px" placeholder="Komentar (opsional)">
                    <button type="submit" class="btn btn-success btn-sm">Kirim</button>
                </div>
            </form>
        @endif
    </div>
@endif