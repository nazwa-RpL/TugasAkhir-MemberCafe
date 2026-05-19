<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Member;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('member')->latest()->get();
        $members = Member::all();
        return view('orders.index', compact('orders', 'members'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required',
            'total' => 'required|numeric',
        ]);

        Order::create($request->all());
        return redirect()->route('orders.index')->with('success', 'Order berhasil ditambahkan!');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Order berhasil dihapus!');
    }
}