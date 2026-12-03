<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\ProductSize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_size_id' => 'required|exists:product_sizes,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $productSize = ProductSize::with('product')->findOrFail($request->product_size_id);

        if ($productSize->quantity < $request->quantity) {
            return redirect()->back()->with('error', 'Недостаточно товара');
        }

        $cart = Session::get('cart', []);
        $id = $productSize->id;

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $request->quantity;
        } else {
            $cart[$id] = [
                'product_size_id' => $productSize->id,
                'name' => $productSize->product->name,
                'size' => $productSize->size,
                'price' => $productSize->product->price,
                'quantity' => $request->quantity,
                'image' => $productSize->product->image,
            ];
        }

        // УМЕНЬШАЕМ КОЛИЧЕСТВО В БАЗЕ (резервируем)
        $productSize->decrement('quantity', $request->quantity);

        Session::put('cart', $cart);
        return redirect()->route('cart.index')->with('success', 'Товар добавлен в корзину');
    }

    public function remove($id)
    {
        $cart = Session::get('cart', []);
        if (isset($cart[$id])) {
            // ВОЗВРАЩАЕМ КОЛИЧЕСТВО ОБРАТНО В БАЗУ
            $productSize = ProductSize::find($id);
            if ($productSize) {
                $productSize->increment('quantity', $cart[$id]['quantity']);
            }
            unset($cart[$id]);
            Session::put('cart', $cart);
        }
        return redirect()->route('cart.index')->with('success', 'Товар удален из корзины');
    }
}