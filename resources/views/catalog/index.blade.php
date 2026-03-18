<x-app-layout>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-4">Katalog Barang</h1>

                @if(session('error'))
                    <div style="margin-bottom: 16px; color: red;">
                        {{ session('error') }}
                    </div>
                @endif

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
                                    @if($product->stock <= 0)
                                        <span style="color: red;">Barang sudah habis</span>
                                    @else
                                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                            @csrf

                                            <input type="number" name="quantity" min="1" max="{{ $product->stock }}" value="1" style="width: 70px; padding: 6px; border: 1px solid #ccc; border-radius: 6px; margin-bottom: 8px;">

                                            <br>

                                            <button type="submit" style="background: blue; color: white; padding: 6px 12px; border-radius: 6px; border: none;">
                                                Masukkan ke Faktur
                                            </button>
                                        </form>
                                    @endif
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