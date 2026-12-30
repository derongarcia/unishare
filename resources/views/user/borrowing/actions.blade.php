{{-- Butuh variabel $borrow. Hanya tombol yang boleh dipakai user ini yang muncul. --}}
<div class="d-flex flex-wrap gap-2">
    @foreach (\App\Models\BorrowRequest::ACTION_LABELS as $action => $label)
        @if ($borrow->canDo($action, auth()->user()))
            <form method="POST" action="{{ route('borrow-requests.update', [$borrow, $action]) }}"
                  @if (in_array($action, ['reject', 'cancel'])) onsubmit="return confirm('Yakin?')" @endif>
                @csrf
                @method('PATCH')
                <button type="submit"
                        class="btn btn-sm {{ in_array($action, ['reject', 'cancel']) ? 'btn-outline-danger' : 'btn-success' }}">
                    {{ $label }}
                </button>
            </form>
        @endif
    @endforeach
</div>