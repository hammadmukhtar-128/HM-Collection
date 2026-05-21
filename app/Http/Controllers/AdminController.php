<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Watch;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $orders       = Order::with('user')->orderBy('created_at', 'desc')->get();
        $totalOrders  = $orders->count();
        $totalRevenue = $orders->sum('total_amount');
        $pending      = $orders->where('status', 'pending')->count();
        $totalWatches = Watch::count();
        $totalUsers   = User::where('is_admin', false)->count();

        return view('admin.dashboard', compact('orders', 'totalOrders', 'totalRevenue', 'pending', 'totalWatches', 'totalUsers'));
    }

    public function updateTracking(Request $request, $orderId)
    {
        $request->validate(['tracking_number' => 'nullable|string|max:255']);
        $order = Order::findOrFail($orderId);
        $order->tracking_number = $request->tracking_number;
        $order->save();
        return redirect()->back()->with('success', 'Tracking number updated.');
    }

    public function updateStatus(Request $request, $orderId)
    {
        $request->validate(['status' => 'required|in:pending,completed,cancelled']);
        $order = Order::findOrFail($orderId);
        $order->status = $request->status;
        $order->save();
        return redirect()->back()->with('success', 'Order status updated.');
    }
}
