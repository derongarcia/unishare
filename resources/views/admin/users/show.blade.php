@extends('layouts.admin')

@section('title', $user->name)

@section('content')
    <a href="{{ route('admin.users.index') }}" class="btn btn-link px-0 mb-2">&larr; Kembali</a>

    <div class="card mb-3">
        <div class="card-body">
            <h1 class="h4 mb-1">{{ $user->name }}</h1>
            <div class="text-muted">{{ $user->email }} · {{ $user->role }}</div>
            <div class="small text-muted mt-1">
                {{ $user->profile->faculty ?? '-' }} · Bergabung {{ $user->created_at->format('d M Y') }}
            </div>
            <div class="mt-2">
                ★ {{ $ratings->isNotEmpty() ? number_format($ratings->avg('rating'), 1) : '0.0' }}
                <span class="text-muted small">({{ $ratings->count() }} review)</span>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card h-100"><div class="card-body">
                <h2 class="h6 fw-semibold">Skills ({{ $user->skills->count() }})</h2>
                @forelse ($user->skills as $skill)
                    <div class="small py-1">{{ $skill->skill_name }} {{ $skill->is_active ? '' : '(hidden)' }}</div>
                @empty
                    <div class="small text-muted">-</div>
                @endforelse
            </div></div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100"><div class="card-body">
                <h2 class="h6 fw-semibold">Items ({{ $user->items->count() }})</h2>
                @forelse ($user->items as $item)
                    <div class="small py-1">{{ $item->name }} · {{ $item->category->name }}</div>
                @empty
                    <div class="small text-muted">-</div>
                @endforelse
            </div></div>
        </div>

        <div class="col-lg-4">
            <div class="card h-100"><div class="card-body">
                <h2 class="h6 fw-semibold">Peminjaman Terakhir</h2>
                @forelse ($borrows as $borrow)
                    <div class="small py-1">{{ $borrow->item->name }} · {{ ucfirst($borrow->status) }}</div>
                @empty
                    <div class="small text-muted">-</div>
                @endforelse
            </div></div>
        </div>
    </div>
@endsection