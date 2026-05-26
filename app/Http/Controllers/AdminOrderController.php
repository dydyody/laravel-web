<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function index() {
        $orders = Order::with('user')->orderBy('created_at','desc')->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }

    public function show($id) {
        $order=Order::with(['user','orderItems.product'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, $id) {
            $order = Order::findOrFail($id);
        
            $order->status = $request->status;
            $order->payment_status = $request->payment_status;
        
            $order->save();
        
            return redirect()->back()
                ->with('success', 'Order updated successfully!');
        
    }
}
