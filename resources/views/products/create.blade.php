<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-4">Tambah Barang</h1>

                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label>Kategori</label>
                        <select name="category_id" class="w-full border rounded p-2">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div style="color: red; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label>Nama Barang</label>
                        <input type="text" name="name" class="w-full border rounded p-2" value="{{ old('name') }}">
                        @error('name')
                            <div style="color: red; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label>Harga Barang</label>
                        <input type="number" name="price" class="w-full border rounded p-2" value="{{ old('price') }}">
                        @error('price')
                            <div style="color: red; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label>Jumlah Barang</label>
                        <input type="number" name="stock" class="w-full border rounded p-2" value="{{ old('stock') }}">
                        @error('stock')
                            <div style="color: red; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label>Foto Barang</label>
                        <input type="file" name="photo" class="w-full border rounded p-2">
                        @error('photo')
                            <div style="color: red; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" style="background: blue; color: white; padding: 8px 14px; border-radius: 6px; border: none;">
                        Simpan
                    </button>

                    <a href="{{ route('products.index') }}" style="background: gray; color: white; padding: 8px 14px; border-radius: 6px; text-decoration: none; display: inline-block; margin-left: 8px;">
                        Kembali
                    </a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>