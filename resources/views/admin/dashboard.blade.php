@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1 class="h4 mb-1">Admin Dashboard</h1>
    <p class="text-muted mb-4">Halo, {{ auth()->user()->name }}. Ini ringkasan platform UniShare.</p>

    <div class="row g-3 mb-4">
        @foreach ($stats as $stat)
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="admin-stat-card">
                    <div class="admin-stat-label">{{ $stat['label'] }}</div>
                    <div class="admin-stat-value">{{ $stat['value'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-5">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h6 fw-semibold mb-3">User Terbaru</h2>
                    <ul class="list-unstyled mb-0">
                        @forelse ($latestUsers as $user)
                            <li class="d-flex justify-content-between py-2 border-bottom">
                                <div>
                                    <div class="fw-semibold">{{ $user->name }}</div>
                                    <div class="small text-muted">{{ $user->email }}</div>
                                </div>
                                <small class="text-muted text-nowrap">{{ $user->created_at->format('d M Y') }}</small>
                            </li>
                        @empty
                            <li class="text-muted">Belum ada user.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-7">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h6 fw-semibold mb-3">Peminjaman Terbaru</h2>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Barang</th>
                                    <th>Peminjam</th>
                                    <th>Periode</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($latestBorrows as $borrow)
                                    <tr>
                                        <td>{{ $borrow->item->name }}</td>
                                        <td>{{ $borrow->borrower->name }}</td>
                                        <td class="small text-nowrap">
                                            {{ $borrow->start_date->format('d M') }} – {{ $borrow->end_date->format('d M') }}
                                        </td>
                                        <td>
                                            <span class="badge {{ $borrow->isOverdue() ? 'text-bg-danger' : 'text-bg-light' }}">
                                                {{ $borrow->isOverdue() ? 'Overdue' : ucfirst($borrow->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-muted">Belum ada peminjaman.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection