<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-4">Tambah Kategori</h1>

                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium">Nama Kategori</label>
                        <input type="text" name="name" class="w-full border rounded p-2" value="{{ old('name') }}">
                        @error('name')
                            <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" style="background: blue; color: white; padding: 8px 14px; border-radius: 6px; border: none;">
                        Simpan
                    </button>
                    <a href="{{ route('categories.index') }}" style="background: gray; color: white; padding: 8px 14px; border-radius: 6px; text-decoration: none; display: inline-block; margin-left: 8px;">
                        Kembali
                    </a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>