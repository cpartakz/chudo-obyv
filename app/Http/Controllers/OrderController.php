<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{
    // Страница оформления заказа (показывает корзину и форму)
    public function checkout()
    {
        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect('/catalog')->with('error', 'Корзина пуста');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('checkout', compact('cart', 'total'));
    }

    // Сохранение заказа в базу
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
        ]);

        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect('/catalog');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Создаем заказ
        $order = Order::create([
            'user_id' => Auth::id(),
            'customer_name' => $request->customer_name,
            'phone' => $request->phone,
            'address' => $request->address,
            'total' => $total,
            'status' => 'new',
        ]);

        // Добавляем позиции заказа
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_size_id' => $item['product_size_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        // Очищаем корзину
        Session::forget('cart');

        return redirect()->route('my.orders')->with('success', 'Заказ успешно оформлен!');
    }

    // НОВЫЙ МЕТОД: Страница "Мои заказы"
    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('items.productSize.product')
            ->latest()
            ->get();

        return view('my-orders', compact('orders'));
    }
}