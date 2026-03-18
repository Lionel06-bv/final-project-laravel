<x-app-layout>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-4">Data Barang</h1>

                @if(session('success'))
                    <div style="margin-bottom: 16px;">
                        {{ session('success') }}
                    </div>
                @endif

                <div style="margin-bottom: 16px;">
                    <a href="{{ route('products.create') }}" style="background: blue; color: white; padding: 8px 14px; border-radius: 6px; text-decoration: none; display: inline-block;">
                        Tambah Barang
                    </a>
                </div>

                <table class="w-full mt-4 border">
                    <thead>
                        <tr>
                            <th class="border p-2">No</th>
                            <th class="border p-2">Kategori</th>
                            <th class="border p-2">Nama Barang</th>
                            <th class="border p-2">Harga</th>
                            <th class="border p-2">Stok</th>
                            <th class="border p-2">Foto</th>
                            <th class="border p-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $index => $product)
                            <tr>
                                <td class="border p-2">{{ $index + 1 }}</td>
                                <td class="border p-2">{{ $product->category->name }}</td>
                                <td class="border p-2">{{ $product->name }}</td>
                                <td class="border p-2">Rp. {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="border p-2">{{ $product->stock }}</td>
                                <td class="border p-2">
                                    @if($product->photo)
                                        <img src="{{ asset('storage/' . $product->photo) }}" width="80">
                                    @else
                                        Tidak ada foto
                                    @endif
                                </td>
                                <td class="border p-2">
                                    <a href="{{ route('products.edit', $product->id) }}" style="background: orange; color: white; padding: 6px 12px; border-radius: 6px; text-decoration: none; display: inline-block;">
                                        Edit
                                    </a>

                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Yakin hapus barang?')" style="background: red; color: white; padding: 6px 12px; border-radius: 6px; border: none; margin-left: 6px;">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="border p-2 text-center">Belum ada barang</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>