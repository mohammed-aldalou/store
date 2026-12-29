<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
        ]);

        Order::create($data);

        return back()->with('success', 'تم إرسال طلبك بنجاح');
    }

    public function index()
    {
        $orders = Order::with('product')->latest()->paginate(10);

        return view('admin.orders.index', compact('orders'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,completed,cancelled',
        ]);

        $order->update($data);

        return back()->with('success', 'تم تحديث حالة الطلب');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return back()->with('success', 'تم حذف الطلب');
    }
}