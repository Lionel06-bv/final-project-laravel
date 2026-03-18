<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-4">Edit Barang</h1>

                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label>Kategori</label>
                        <select name="category_id" class="w-full border rounded p-2">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div style="color: red; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label>Nama Barang</label>
                        <input type="text" name="name" class="w-full border rounded p-2" value="{{ old('name', $product->name) }}">
                        @error('name')
                            <div style="color: red; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label>Harga Barang</label>
                        <input type="number" name="price" class="w-full border rounded p-2" value="{{ old('price', $product->price) }}">
                        @error('price')
                            <div style="color: red; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label>Jumlah Barang</label>
                        <input type="number" name="stock" class="w-full border rounded p-2" value="{{ old('stock', $product->stock) }}">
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

                    @if($product->photo)
                        <div class="mb-4">
                            <img src="{{ asset('storage/' . $product->photo) }}" width="100">
                        </div>
                    @endif

                    <button type="submit" style="background: orange; color: white; padding: 8px 14px; border-radius: 6px; border: none;">
                        Update
                    </button>

                    <a href="{{ route('products.index') }}" style="background: gray; color: white; padding: 8px 14px; border-radius: 6px; text-decoration: none; display: inline-block; margin-left: 8px;">
                        Kembali
                    </a>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>