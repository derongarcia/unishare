@extends('layouts.admin')

@section('title', 'Reports')

@section('content')
    <h1 class="h4 mb-3">Reports</h1>

    <form method="GET" class="row g-2 align-items-end mb-3">
        <div class="col-md-3">
            <label class="form-label small">Dari</label>
            <input type="date" name="from" value="{{ $from->toDateString() }}" class="form-control @error('from') is-invalid @enderror">
        </div>
        <div class="col-md-3">
            <label class="form-label small">Sampai</label>
            <input type="date" name="to" value="{{ $to->toDateString() }}" class="form-control @error('to') is-invalid @enderror">
            @error('to') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-3"><button class="btn btn-success w-100">Tampilkan</button></div>
        <div class="col-md-3">
            <a href="{{ route('admin.reports.export', ['from' => $from->toDateString(), 'to' => $to->toDateString()]) }}"
               class="btn btn-outline-secondary w-100">Export CSV</a>
        </div>
    </form>

    <div class="row g-3 mb-3">
        @foreach ($summary as $label => $value)
            <div class="col-6 col-lg">
                <div class="admin-stat-card">
                    <div class="admin-stat-label">{{ $label }}</div>
                    <div class="admin-stat-value">{{ $value }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card h-100"><div class="card-body">
                <h2 class="h6 fw-semibold mb-3">Status Peminjaman</h2>
                @forelse ($statusCounts as $status => $count)
                    <div class="d-flex justify-content-between py-1">
                        <span>{{ ucfirst($status) }}</span><span class="fw-semibold">{{ $count }}</span>
                    </div>
                @empty
                    <p class="text-muted mb-0">Tidak ada data.</p>
                @endforelse
            </div></div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100"><div class="card-body">
                <h2 class="h6 fw-semibold mb-3">Kategori Terpopuler</h2>
                @forelse ($topCategories as $name => $count)
                    <div class="d-flex justify-content-between py-1">
                        <span>{{ $name }}</span><span class="fw-semibold">{{ $count }}x dipinjam</span>
                    </div>
                @empty
                    <p class="text-muted mb-0">Tidak ada data.</p>
                @endforelse
            </div></div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100"><div class="card-body">
                <h2 class="h6 fw-semibold mb-3">Barang Terlaris</h2>
                @forelse ($topItems as $name => $row)
                    <div class="d-flex justify-content-between py-1">
                        <span>{{ $name }} <small class="text-muted">({{ $row['count'] }}x)</small></span>
                        <span class="fw-semibold">{{ \App\Models\Item::rupiah($row['total']) }}</span>
                    </div>
                @empty
                    <p class="text-muted mb-0">Tidak ada data.</p>
                @endforelse
            </div></div>
        </div>

        <div class="col-lg-6">
            <div class="card h-100"><div class="card-body">
                <h2 class="h6 fw-semibold mb-3">Pemilik dengan Pendapatan Tertinggi</h2>
                @forelse ($topOwners as $name => $total)
                    <div class="d-flex justify-content-between py-1">
                        <span>{{ $name }}</span><span class="fw-semibold">{{ \App\Models\Item::rupiah($total) }}</span>
                    </div>
                @empty
                    <p class="text-muted mb-0">Tidak ada data.</p>
                @endforelse
            </div></div>
        </div>
    </div>
@endsection