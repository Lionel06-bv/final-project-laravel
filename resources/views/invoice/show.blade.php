<x-app-layout>
    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-4">Detail Faktur</h1>

                @if(session('success'))
                    <div style="margin-bottom: 16px;">
                        {{ session('success') }}
                    </div>
                @endif

                <p><strong>Nomor Invoice:</strong> {{ $invoice->invoice_number }}</p>
                <p><strong>Nama User:</strong> {{ $invoice->user->name }}</p>
                <p><strong>Alamat Pengiriman:</strong> {{ $invoice->shipping_address }}</p>
                <p><strong>Kode Pos:</strong> {{ $invoice->postal_code }}</p>

                <table class="w-full mt-4 border">
                    <thead>
                        <tr>
                            <th class="border p-2">No</th>
                            <th class="border p-2">Barang</th>
                            <th class="border p-2">Kategori</th>
                            <th class="border p-2">Harga</th>
                            <th class="border p-2">Qty</th>
                            <th class="border p-2">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->items as $index => $item)
                            <tr>
                                <td class="border p-2">{{ $index + 1 }}</td>
                                <td class="border p-2">{{ $item->product->name }}</td>
                                <td class="border p-2">{{ $item->product->category->name }}</td>
                                <td class="border p-2">Rp. {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="border p-2">{{ $item->quantity }}</td>
                                <td class="border p-2">Rp. {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <h2 style="margin-top: 20px;">Total: Rp. {{ number_format($invoice->total_price, 0, ',', '.') }}</h2>

                <button onclick="window.print()" style="background: green; color: white; padding: 8px 14px; border-radius: 6px; border: none; margin-top: 16px;">
                    Cetak Faktur
                </button>
            </div>
        </div>
    </div>
</x-app-layout>