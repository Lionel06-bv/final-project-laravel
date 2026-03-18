<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    public function addToCart(Request $request, Product $product)
    {
        if ($product->stock <= 0) {
            return back()->with('error', 'Barang sudah habis');
        }

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $quantity = (int) $request->quantity;

        if ($quantity > $product->stock) {
            return back()->with('error', 'Jumlah melebihi stok yang tersedia');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$product->id])) {
            $newQty = $cart[$product->id]['quantity'] + $quantity;

            if ($newQty > $product->stock) {
                return back()->with('error', 'Jumlah total di faktur melebihi stok');
            }

            $cart[$product->id]['quantity'] = $newQty;
        } else {
            $cart[$product->id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'category' => $product->category->name,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('invoice.create')->with('success', 'Barang dimasukkan ke faktur');
    }

    public function create()
    {
        $cart = session()->get('cart', []);
        return view('invoice.create', compact('cart'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string|min:10|max:100',
            'postal_code' => 'required|digits:5',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Keranjang masih kosong');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $invoice = Invoice::create([
            'user_id' => Auth::id(),
            'invoice_number' => 'INV-' . date('YmdHis'),
            'shipping_address' => $request->shipping_address,
            'postal_code' => $request->postal_code,
            'total_price' => $total,
        ]);

        foreach ($cart as $productId => $item) {
            $subtotal = $item['price'] * $item['quantity'];

            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'product_id' => $productId,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'subtotal' => $subtotal,
            ]);

            $product = Product::find($productId);
            if ($product) {
                $product->decrement('stock', $item['quantity']);
            }
        }

        session()->forget('cart');

        return redirect()->route('invoice.show', $invoice->id)->with('success', 'Invoice berhasil dibuat');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('items.product.category', 'user');
        return view('invoice.show', compact('invoice'));
    }
}