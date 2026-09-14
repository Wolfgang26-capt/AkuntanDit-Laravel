<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $product = Product::findOrFail($request->product_id);

        $order = Order::create([
            'user_id' => Auth::id(),
            'order_number' => 'ORD-' . date('YmdHis'),
            'total_amount' => $product->price,
            'status' => 'pending',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => $product->price,
            'subtotal' => $product->price,
        ]);

        return redirect()->route('orders.checkout', $order)
            ->with('success', 'Order berhasil dibuat.');
    }

    public function show(Order $order)
    {
        $order->load('items.product');

        return view('orders.checkout', compact('order'));
    }

    public function payment(Order $order)
    {
        return view('orders.payment', compact('order'));
    }

    public function pay(Request $request, Order $order)
    {
        $request->validate([
        'payment_method' => 'required|in:qris,bank_transfer,emoney',
    ]);

    $order->update([
        'payment_method' => $request->payment_method,
        'status' => 'paid',
    ]);

    return redirect()->route('orders.success', $order);
    }

    public function success(Order $order)
    {
        $order->load('items.product');

    return view('orders.success', compact('order'));
    }
}
