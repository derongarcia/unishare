@extends('layouts.admin')

@section('title', 'Transactions')

@section('content')
    <h1 class="h4 mb-3">Transactions</h1>

    <div class="row g-3 mb-3">
        @foreach ($summary as $label => $value)
            <div class="col-12 col-md-4">
                <div class="admin-stat-card">
                    <div class="admin-stat-label">{{ $label }}</div>
                    <div class="admin-stat-value">{{ $value }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama user">
        </div>
        <div class="col-md-3">
            <select name="type" class="form-select">
                <option value="">Semua jenis</option>
                @foreach (\App\Models\Transaction::TYPES as $value => $label)
                    <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3"><button class="btn btn-success w-100">Filter</button></div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr><th>Tanggal</th><th>User</th><th>Jenis</th><th>Keterangan</th><th class="text-end">Jumlah</th></tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $trx)
                        <tr>
                            <td class="small text-nowrap">{{ $trx->created_at->format('d M Y H:i') }}</td>
                            <td>{{ $trx->user->name }}</td>
                            <td>{{ $trx->typeLabel() }}</td>
                            <td>
                                @if ($trx->borrowRequest)
                                    <a href="{{ route('admin.borrowings.show', $trx->borrowRequest) }}">{{ $trx->description }}</a>
                                @else
                                    {{ $trx->description }}
                                @endif
                            </td>
                            <td class="text-end fw-semibold text-nowrap {{ $trx->isIncome() ? 'text-primary' : 'text-danger' }}">
                                {{ $trx->amountLabel() }}
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $transactions->links('pagination::bootstrap-5') }}</div>
@endsection