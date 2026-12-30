@php
$menus = [
['label' => 'Dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard'],
['label' => 'Users', 'route' => 'admin.users.index', 'pattern' => 'admin.users.*'],
['label' => 'Skills', 'route' => 'admin.skills.index', 'pattern' => 'admin.skills.*'],
['label' => 'Items', 'route' => 'admin.items.index', 'pattern' => 'admin.items.*'],
['label' => 'Categories', 'route' => 'admin.categories.index', 'pattern' => 'admin.categories.*'],
['label' => 'Borrowing', 'route' => 'admin.borrowings.index', 'pattern' => 'admin.borrowings.*'],
['label' => 'Transactions', 'route' => 'admin.transactions.index', 'pattern' => 'admin.transactions.*'],
['label' => 'Reports', 'route' => 'admin.reports.index', 'pattern' => 'admin.reports.*'],
];
@endphp

<aside class="sidebar">
    <div class="sidebar-logo">Unishare <span class="sidebar-badge">Admin</span></div>

    <div class="sidebar-label">Admin Panel</div>
    <nav class="sidebar-menu">
        {{-- Bab 3.4: @foreach untuk mengulang menu --}}
        @foreach ($menus as $menu)
            <a href="{{ Route::has($menu['route']) ? route($menu['route']) : '#' }}"
               class="sidebar-link {{ request()->routeIs($menu['pattern']) ? 'active' : '' }}">
                {{ $menu['label'] }}
            </a>
        @endforeach
    </nav>
    <div class="sidebar-account">
        <div class="sidebar-label">Account</div>
        <div class="sidebar-user">
            <span class="sidebar-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <div>
                <div class="sidebar-user-name">{{ auth()->user()->name }}</div>
                <div class="sidebar-user-role">Administrator</div>
            </div>
        </div>
    </div>

    <!-- admin juga bisa melihat sebagai user -->
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary w-100 mb-2">Lihat sebagai User</a>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-outline-danger w-100">Logout</button>
    </form>
</aside>