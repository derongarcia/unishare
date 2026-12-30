<x-layouts.user title="Edit Barang" active="borrowing">
    <h1 class="h4 fw-bold mb-3">Edit Barang</h1>
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form action="{{ route('borrowing.update', $item) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                @include('user.borrowing.form')
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-success">Simpan</button>
                    <a href="{{ route('borrowing.show', $item) }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.user>