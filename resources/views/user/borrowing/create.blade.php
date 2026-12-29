<x-layouts.user title="List an Item" active="borrowing">
    @push('styles')
        @vite('resources/css/pages/borrowing.css')
    @endpush

    <div class="borrowing-create-page">
        <a href="{{ route('borrowing.index') }}"
                class="borrowing-back-button">
                Back to Item List
        </a>

        <div class="borrowing-create-header">
            <h1>List an Item</h1>
            <p>Add an item that other students can borrow.</p>
        </div>

        <div class="borrowing-create-card">
            <form action="{{ route('borrowing.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @include('user.borrowing.form')
                <button type="submit" class="btn btn-success">Simpan Barang</button>
            </form>
        </div>
    </div>
</x-layouts.user>