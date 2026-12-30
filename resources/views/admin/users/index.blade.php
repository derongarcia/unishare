@extends('layouts.admin')

@section('title', 'Users')

@section('content')
    <h1 class="h4 mb-3">Users</h1>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama / email">
        </div>
        <div class="col-md-3">
            <select name="role" class="form-select">
                <option value="">Semua role</option>
                <option value="user" @selected(request('role') === 'user')>User</option>
                <option value="admin" @selected(request('role') === 'admin')>Admin</option>
            </select>
        </div>
        <div class="col-md-3">
            <button class="btn btn-success w-100">Filter</button>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Role</th>
                        <th class="text-center">Skills</th>
                        <th class="text-center">Items</th>
                        <th class="text-center">Pinjam</th>
                        <th>Bergabung</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $user->name }}</div>
                                <div class="small text-muted">{{ $user->email }}</div>
                            </td>
                            <td><span class="badge {{ $user->isAdmin() ? 'text-bg-dark' : 'text-bg-light' }}">{{ $user->role }}</span></td>
                            <td class="text-center">{{ $user->skills_count }}</td>
                            <td class="text-center">{{ $user->items_count }}</td>
                            <td class="text-center">{{ $user->borrow_requests_count }}</td>
                            <td class="small">{{ $user->created_at->format('d M Y') }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.users.show', $user) }}" class="btn btn-sm btn-outline-secondary">Detail</a>
                                @unless ($user->isAdmin())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline"
                                          onsubmit="return confirm('Hapus user {{ $user->name }} beserta semua datanya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada user.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>
@endsection