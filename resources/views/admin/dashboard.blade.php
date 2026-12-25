@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <h1 class="h4 mb-1">Admin Dashboard</h1>
    <p class="text-muted mb-4">Halo, {{ auth()->user()->name }}. Ini ringkasan platform UniShare.</p>

    @php
        $stats = [
            ['label' => 'Total Users',       'value' => '—'],
            ['label' => 'Skills',            'value' => '—'],
            ['label' => 'Items',             'value' => '—'],
            ['label' => 'Peminjaman Aktif',  'value' => '—'],
        ];
    @endphp

    <div class="row g-3">
        @foreach ($stats as $stat)
            <div class="col-12 col-sm-6 col-lg-3">
                <div class="admin-stat-card">
                    <div class="admin-stat-label">{{ $stat['label'] }}</div>
                    <div class="admin-stat-value">{{ $stat['value'] }}</div>
                </div>
            </div>
        @endforeach
    </div>
@endsection