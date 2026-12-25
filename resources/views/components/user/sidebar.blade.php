@props(['active' => ''])

@php
    $menus = [
        ['key' => 'dashboard',    'label' => 'Dashboard',      'route' => 'dashboard'],
        ['key' => 'skills',       'label' => 'Skill Exchange', 'route' => 'skills.index'],
        ['key' => 'borrowing',    'label' => 'Borrowing',      'route' => 'borrowing.index'],
        ['key' => 'transactions', 'label' => 'Transactions',   'route' => 'transactions.index'],
        ['key' => 'profile',      'label' => 'Profile',        'route' => 'profile'],
        ['key' => 'settings',     'label' => 'Settings',       'route' => 'settings.profile'],
    ];

    $user = auth()->user();
    $userName = $user?->name ?? 'user';
    $roleLabel = $user?->isAdmin() ? 'Admin' : 'Student'; 
@endphp

<aside class="sidebar">
    <div class="sidebar-logo">UniShare</div>

    <div class="sidebar-label">Main</div>
    <nav class="sidebar-menu">
        @foreach ($menus as $menu)
            <a href="{{ Route::has($menu['route']) ? route($menu['route']) : '#' }}"
               @class(['sidebar-link', 'active' => $active === $menu['key']])>
                {{ $menu['label'] }}
            </a>
        @endforeach
    </nav>

    <div class="sidebar-account">
        <div class="sidebar-label">Account</div>
        <div class="sidebar-user">
            <span class="sidebar-avatar">{{ strtoupper(substr($userName, 0, 1)) }}</span>
            <div>
                <div class="sidebar-user-name">{{ $userName }}</div>
                <div class="sidebar-user-role">{{ $roleLabel }}</div>
            </div>
        </div>
    </div>
    @if ($user?->isAdmin())
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary w-100 mb-2">Admin Panel</a>
    @endif
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-danger w-100">Logout</button>
    </form>
</aside>
