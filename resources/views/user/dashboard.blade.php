<x-layouts.user title="Dashboard" active="dashboard">
    @push('styles')
        @vite('resources/css/pages/dashboard.css')
    @endpush

    @push('scripts')
        @vite('resources/js/pages/dashboard.js')
    @endpush

    <section class="dash-greeting d-flex align-items-center gap-3 mb-4">
        <span class="dash-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
        <div>
            <h1 class="h4 fw-bold mb-0">
                <span id="greeting">Hello</span>, {{ auth()->user()->name }}!
            </h1>
            <p class="small text-body-secondary mb-0">Here's what's happening in your campus community.</p>
        </div>
    </section>

    <div class="row g-3 mb-3">
        <div class="col-12 col-lg-4">
            <a href="{{ route('skills.requests') }}" class="card h-100 text-decoration-none">
                <div class="card-body">
                    <div class="small text-body-secondary">Skill Exchanges</div>
                    <div class="fs-4 fw-bold">{{ $activeExchanges }}</div>
                    <div class="small text-body-secondary">active</div>
                </div>
            </a>
        </div>

        <div class="col-12 col-lg-4">
            <a href="{{ route('borrowing.my') }}" class="card h-100 text-decoration-none">
                <div class="card-body">
                    <div class="small text-body-secondary">Borrowed Items</div>
                    <div class="fs-4 fw-bold">{{ $borrowedCount }}</div>
                    <div class="small text-body-secondary">ongoing</div>
                </div>
            </a>
        </div>

        <div class="col-12 col-lg-4">
            <a href="{{ route('transactions.index') }}" class="card h-100 text-decoration-none">
                <div class="card-body">
                    <div class="small text-body-secondary">This Month</div>
                    <div class="fs-4 fw-bold">{{ \App\Models\Item::rupiah($monthSpending) }}</div>
                    <div class="small text-body-secondary">rental expenses</div>
                </div>
            </a>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-lg-8">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h6 fw-semibold mb-1">Skill Exchange</h2>
                    <p class="small text-body-secondary mb-3">Find students who can teach what you want to learn.</p>

                    <div class="d-flex flex-column gap-2">
                        @forelse ($recommendedSkills as $skill)
                            <a href="{{ route('skills.show', $skill) }}" class="dash-skill-row row g-0 rounded px-3 py-2 text-decoration-none">
                                <div class="col-sm-5 fw-semibold">{{ $skill->skill_name }}</div>
                                <div class="col-sm-7 small text-primary">
                                    {{ ucfirst($skill->experience_level) }} · oleh {{ $skill->user->name }}
                                </div>
                            </a>
                        @empty
                            <p class="small text-body-secondary mb-0">Belum ada skill dari user lain.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card h-100">
                <div class="card-body">
                    @php
                        $dueSoon = $ongoingBorrows->filter(
                            fn ($b) => $b->status === 'active' && $b->end_date->lte(today()->addDay())
                        );
                    @endphp

                    <h2 class="h6 fw-semibold mb-1">Your Borrowing</h2>
                    <p class="small text-body-secondary mb-3">
                        {{ $dueSoon->count() }} item due soon
                    </p>

                    @forelse ($ongoingBorrows as $borrow)
                        @php $isDueSoon = $dueSoon->contains('id', $borrow->id); @endphp

                        <!-- Hampir jatuh tempo: latar kuning -->
                        <div class="rounded px-3 py-2 mb-2 {{ $isDueSoon ? 'bg-warning-subtle' : '' }}">
                            <div class="fw-semibold">{{ $borrow->item->name }}</div>
                            <div class="small {{ $isDueSoon ? 'text-primary' : 'text-body-secondary' }}">
                                @if ($borrow->status === 'returned')
                                    Menunggu konfirmasi pemilik
                                @elseif ($borrow->status === 'accepted')
                                    Diterima · ambil {{ $borrow->start_date->format('d M') }}
                                @elseif ($borrow->isOverdue())
                                    Terlambat sejak {{ $borrow->end_date->format('d M') }}
                                @elseif ($borrow->end_date->isToday())
                                    Kembalikan hari ini
                                @elseif ($borrow->end_date->isTomorrow())
                                    Kembalikan besok
                                @else
                                    {{ ucfirst($borrow->status) }} · sampai {{ $borrow->end_date->format('d M') }}
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="small text-body-secondary mb-0">Tidak ada pinjaman berjalan.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Aktivitas terbaru -->
    <div class="card">
        <div class="card-body">
            <h2 class="h6 fw-semibold mb-2">Recent Activity</h2>

            <ul class="list-unstyled mb-0">
                @forelse ($activities as $activity)
                    <li class="d-flex align-items-start gap-3 py-2">
                        <span class="dash-dot rounded-circle flex-shrink-0 mt-2 {{ $activity['color'] }}"></span>
                        <div class="flex-grow-1">
                            <div class="fw-medium">{{ $activity['title'] }}</div>
                            <div class="small text-body-secondary">{{ $activity['detail'] }}</div>
                        </div>
                        <span class="small text-body-secondary text-nowrap">{{ $activity['time']->diffForHumans() }}</span>
                    </li>
                @empty
                    <li class="small text-body-secondary py-2">Belum ada aktivitas.</li>
                @endforelse
            </ul>
        </div>
    </div>

</x-layouts.user>