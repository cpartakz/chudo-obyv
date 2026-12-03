<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\Text;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $texts = Text::with('user')->latest()->get();
        $users = User::with('role')->get();
        $orders = Order::with(['user', 'items.productSize.product'])->latest()->get();

        return view('admin.index', compact('texts', 'users', 'orders'));
    }

    public function deleteText($id)
    {
        Text::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Статья удалена');
    }

    public function changeRole(Request $request, $id)
    {
        User::findOrFail($id)->update(['role_id' => $request->role_id]);
        return redirect()->back()->with('success', 'Роль изменена');
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:new,processing,shipped,completed,cancelled',
        ]);

        Order::findOrFail($id)->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Статус заказа обновлён');
    }
}