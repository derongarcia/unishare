@extends('layouts.admin')

@section('title', 'Skills')

@section('content')
    <h1 class="h4 mb-3">Skills</h1>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-6">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama skill">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                <option value="active" @selected(request('status') === 'active')>Tampil</option>
                <option value="hidden" @selected(request('status') === 'hidden')>Disembunyikan</option>
            </select>
        </div>
        <div class="col-md-3"><button class="btn btn-success w-100">Filter</button></div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr><th>Skill</th><th>Pemilik</th><th>Kategori</th><th>Level</th><th>Status</th><th class="text-end">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($skills as $skill)
                        <tr>
                            <td class="fw-semibold">{{ $skill->skill_name }}</td>
                            <td><a href="{{ route('admin.users.show', $skill->user) }}">{{ $skill->user->name }}</a></td>
                            <td>{{ $skill->category }}</td>
                            <td>{{ ucfirst($skill->experience_level) }}</td>
                            <td>
                                <span class="badge {{ $skill->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $skill->is_active ? 'Tampil' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <form method="POST" action="{{ route('admin.skills.toggle', $skill) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-outline-secondary">{{ $skill->is_active ? 'Sembunyikan' : 'Tampilkan' }}</button>
                                </form>
                                <form method="POST" action="{{ route('admin.skills.destroy', $skill) }}" class="d-inline"
                                      onsubmit="return confirm('Hapus skill ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada skill.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $skills->links('pagination::bootstrap-5') }}</div>
@endsection