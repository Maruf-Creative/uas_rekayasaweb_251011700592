<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = Cart::with(['items.product.category'])
            ->firstOrCreate(['user_id' => $request->user()->id]);

        $items = $cart->items->filter(fn ($item) => $item->product !== null);
        $total = $items->sum(fn ($item) => (float) $item->product->price * $item->quantity);

        return view('cart.index', compact('cart', 'items', 'total'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ], [
            'quantity.min' => 'Jumlah pembelian minimal 1.',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($product->status !== Product::STATUS_ACTIVE) {
            return back()->with('error', 'Produk ini sedang tidak aktif dan tidak dapat ditambahkan ke keranjang.');
        }

        $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);
        $existingItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->first();

        $desiredQty = ($existingItem?->quantity ?? 0) + (int) $validated['quantity'];

        if ($desiredQty > $product->stock) {
            return back()->with('error', 'Stok tersedia untuk '.$product->name.' hanya '.$product->stock.' unit.');
        }

        if ($existingItem) {
            $existingItem->update(['quantity' => $desiredQty]);
        } else {
            CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'quantity' => $desiredQty,
            ]);
        }

        return redirect()->route('cart.index')->with('success', $product->name.' ditambahkan ke keranjang.');
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        if ($cartItem->cart->user_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ], [
            'quantity.min' => 'Jumlah minimal 1 unit.',
        ]);

        $product = $cartItem->product;
        if (! $product || $product->status !== Product::STATUS_ACTIVE) {
            return back()->with('error', 'Produk tidak lagi tersedia.');
        }

        if ((int) $validated['quantity'] > $product->stock) {
            return back()->with('error', 'Stok tersedia untuk '.$product->name.' hanya '.$product->stock.' unit.');
        }

        $cartItem->update(['quantity' => (int) $validated['quantity']]);

        return back()->with('success', 'Jumlah produk berhasil diperbarui.');
    }

    public function destroy(Request $request, CartItem $cartItem): RedirectResponse
    {
        if ($cartItem->cart->user_id !== $request->user()->id) {
            abort(403);
        }

        $cartItem->delete();

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
