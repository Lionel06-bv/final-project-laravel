<x-app-layout>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-4">Buat Faktur</h1>

                @if(session('success'))
                    <div style="margin-bottom: 16px;">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="w-full mt-4 border">
                    <thead>
                        <tr>
                            <th class="border p-2">No</th>
                            <th class="border p-2">Nama Barang</th>
                            <th class="border p-2">Kategori</th>
                            <th class="border p-2">Harga</th>
                            <th class="border p-2">Qty</th>
                            <th class="border p-2">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @forelse($cart as $index => $item)
                            @php
                                $subtotal = $item['price'] * $item['quantity'];
                                $total += $subtotal;
                            @endphp
                            <tr>
                                <td class="border p-2">{{ $loop->iteration }}</td>
                                <td class="border p-2">{{ $item['name'] }}</td>
                                <td class="border p-2">{{ $item['category'] }}</td>
                                <td class="border p-2">Rp. {{ number_format($item['price'], 0, ',', '.') }}</td>
                                <td class="border p-2">{{ $item['quantity'] }}</td>
                                <td class="border p-2">Rp. {{ number_format($subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="border p-2 text-center">Belum ada barang di faktur</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <h2 style="margin-top: 20px;">Total: Rp. {{ number_format($total, 0, ',', '.') }}</h2>

                <form action="{{ route('invoice.store') }}" method="POST" style="margin-top: 20px;">
                    @csrf

                    <div style="margin-bottom: 16px;">
                        <label>Alamat Pengiriman</label>
                        <input type="text" name="shipping_address" class="w-full border rounded p-2" value="{{ old('shipping_address') }}">
                    </div>

                    <div style="margin-bottom: 16px;">
                        <label>Kode Pos</label>
                        <input type="text" name="postal_code" class="w-full border rounded p-2" value="{{ old('postal_code') }}">
                    </div>

                    <button type="submit" style="background: blue; color: white; padding: 8px 14px; border-radius: 6px; border: none;">
                        Simpan Faktur
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>