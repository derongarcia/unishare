<x-layouts.user title="Transactions" active="transactions">
    @push('styles')
        @vite('resources/css/pages/transactions.css')
    @endpush

    @push('scripts')
        @vite('resources/js/pages/transactions.js')
    @endpush

    @php
        $maxFlow = max($income, $spending, 1);   // supaya tidak dibagi 0
    @endphp

    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Transactions</h1>
        <p class="text-body-secondary mb-0">Track your borrowing income, spending, and available balance.</p>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100"><div class="card-body">
                <div class="small text-body-secondary">Saldo Bersih</div>
                <div class="fs-5 fw-bold {{ $balance < 0 ? 'text-danger' : '' }}">{{ \App\Models\Item::rupiah(abs($balance)) }}</div>
                <div class="small text-body-secondary">{{ $balance < 0 ? 'Lebih banyak keluar' : 'Masuk - keluar' }}</div>
            </div></div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100"><div class="card-body">
                <div class="small text-body-secondary">Total Pendapatan</div>
                <div class="fs-5 fw-bold">{{ \App\Models\Item::rupiah($income) }}</div>
                <div class="small text-body-secondary">Dari meminjamkan</div>
            </div></div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100"><div class="card-body">
                <div class="small text-body-secondary">Total Pengeluaran</div>
                <div class="fs-5 fw-bold">{{ \App\Models\Item::rupiah($spending) }}</div>
                <div class="small text-body-secondary">Biaya sewa</div>
            </div></div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card h-100"><div class="card-body">
                <div class="small text-body-secondary">Deposit Ditahan</div>
                <div class="fs-5 fw-bold">{{ \App\Models\Item::rupiah($depositHeld) }}</div>
                <div class="small text-body-secondary">Kembali saat selesai</div>
            </div></div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12 col-lg-8">
            <div class="card h-100"><div class="card-body">
                <h2 class="h6 fw-semibold mb-1">Money Flow</h2>
                <p class="small text-body-secondary mb-3">Pendapatan vs pengeluaran</p>

                <div class="d-flex justify-content-between small mb-1">
                    <span>Pendapatan</span>
                    <span class="fw-bold text-primary">{{ \App\Models\Item::rupiah($income) }}</span>
                </div>
                <div class="progress mb-3" style="height: 10px;">
                    <div class="progress-bar bg-primary" style="width: {{ round($income / $maxFlow * 100) }}%"></div>
                </div>

                <div class="d-flex justify-content-between small mb-1">
                    <span>Pengeluaran</span>
                    <span class="fw-bold">{{ \App\Models\Item::rupiah($spending) }}</span>
                </div>
                <div class="progress" style="height: 10px;">
                    <div class="progress-bar bg-warning" style="width: {{ round($spending / $maxFlow * 100) }}%"></div>
                </div>
            </div></div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card h-100"><div class="card-body">
                <h2 class="h6 fw-semibold mb-1">Bulan Ini</h2>
                <p class="small text-body-secondary mb-3">Perubahan saldo</p>

                @php $net = $monthIn - $monthOut; @endphp
                <div class="h3 fw-bold mb-2 {{ $net < 0 ? 'text-danger' : 'text-primary' }}">
                    {{ $net < 0 ? '-' : '+' }} {{ \App\Models\Item::rupiah(abs($net)) }}
                </div>
                <div class="small text-body-secondary">
                    <div>Masuk: {{ \App\Models\Item::rupiah($monthIn) }}</div>
                    <div>Keluar: {{ \App\Models\Item::rupiah($monthOut) }}</div>
                </div>
            </div></div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h6 fw-semibold mb-0">Riwayat Transaksi</h2>

                <form method="GET" action="{{ route('transactions.index') }}" class="d-flex gap-2">
                    <select name="type" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="">Semua jenis</option>
                        @foreach (\App\Models\Transaction::TYPES as $value => $label)
                            <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table trx-table align-middle mb-0">
                    <tbody>
                        @forelse ($transactions as $trx)
                            <tr>
                                <td class="small text-body-secondary text-nowrap">{{ $trx->created_at->format('d M Y') }}</td>
                                <td>
                                    <a href="{{ route('transactions.show', $trx) }}" class="trx-link fw-bold">{{ $trx->description }}</a>
                                </td>
                                <td class="text-body-secondary">{{ $trx->typeLabel() }}</td>
                                <td class="text-end fw-semibold text-nowrap {{ $trx->isIncome() ? 'text-primary' : 'text-danger' }}">
                                    {{ $trx->amountLabel() }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-body-secondary py-4">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">{{ $transactions->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</x-layouts.user>