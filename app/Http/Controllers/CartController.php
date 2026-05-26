<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller; // Gunakan Controller bawaan Laravel
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get();

        $total = $cartItems->sum(function($item){
            // Tambahkan pengecekan safety jika produk terhapus
            return $item->product ? $item->product->price * $item->quantity : 0;
        });
        
        return view('customer.cart', compact('cartItems', 'total'));
    }

    public function add(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        
        if ($product->stock <= 0) {
            return redirect()->back()->with('error', 'Product is out of stock');
        }

        // PERBAIKAN: Gunakan Auth::id() yang benar
        $cartItem = Cart::where('user_id', Auth::id())
                        ->where('product_id', $productId)
                        ->first();

        if ($cartItem) {
            // PERBAIKAN: Jika sudah ada, tambahkan quantity-nya
            $newQuantity = $cartItem->quantity + $request->input('quantity', 1);
            
            if ($newQuantity > $product->stock) {
                return redirect()->back()->with('error', 'Out Of Stock');
            }

            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            // Jika barang baru, buat data baru
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $productId,
                'quantity' => $request->input('quantity', 1),
            ]);
        }

        return redirect()->route('customer.cart')->with('success', 'Product Added To Cart');
    }

    public function remove ($cartId) // Pastikan nama variabel konsisten
    {
        // PERBAIKAN: Hapus kutipan pada $cartId
        Cart::where('id', $cartId)
            ->where('user_id', Auth::id())
            ->delete();

        return redirect()->back()->with('success', 'Item removed from cart');
    }
}