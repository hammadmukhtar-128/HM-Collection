@extends('layouts.app')

@section('title', 'Admin Dashboard – HM Collection')

@section('styles')
<style>
    body { background: #0f172a; }
    main { max-width: 1400px; }

    .admin-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem; }
    .admin-title { font-size: 1.75rem; font-weight: 800; color: white; }
    .admin-title span { background: linear-gradient(135deg,#a78bfa,#818cf8); -webkit-background-clip:text; -webkit-text-fill-color:transparent; }
    .admin-subtitle { font-size: 0.875rem; color: #64748b; margin-top: 0.25rem; }

    /* Stats */
    .stats-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 1.25rem; margin-bottom: 2.5rem; }
    .stat-card {
        background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);
        border-radius: 16px; padding: 1.5rem; transition: all 0.3s;
    }
    .stat-card:hover { background: rgba(255,255,255,0.07); transform: translateY(-2px); }
    .stat-icon { font-size: 1.75rem; margin-bottom: 0.75rem; }
    .stat-num  { font-size: 2rem; font-weight: 800; color: white; }
    .stat-label { font-size: 0.8rem; color: #64748b; font-weight: 500; margin-top: 0.2rem; }
    .stat-card.purple .stat-num { color: #a78bfa; }
    .stat-card.blue   .stat-num { color: #60a5fa; }
    .stat-card.green  .stat-num { color: #34d399; }
    .stat-card.orange .stat-num { color: #fb923c; }
    .stat-card.red    .stat-num { color: #f87171; }

    /* Table Panel */
    .panel {
        background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);
        border-radius: 20px; overflow: hidden;
    }
    .panel-header { padding: 1.5rem 2rem; border-bottom: 1px solid rgba(255,255,255,0.06); display: flex; justify-content: space-between; align-items: center; }
    .panel-title { font-size: 1.1rem; font-weight: 700; color: white; }

    table { width: 100%; border-collapse: collapse; }
    thead th { padding: 1rem 1.25rem; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.8px; color: #475569; text-align: left; border-bottom: 1px solid rgba(255,255,255,0.06); white-space: nowrap; }
    tbody tr { border-bottom: 1px solid rgba(255,255,255,0.04); transition: background 0.2s; }
    tbody tr:last-child { border-bottom: none; }
    tbody tr:hover { background: rgba(255,255,255,0.03); }
    td { padding: 1rem 1.25rem; color: #e2e8f0; font-size: 0.875rem; vertical-align: middle; }

    .order-num { font-weight: 700; color: #a78bfa; }
    .customer-name { font-weight: 600; color: white; }
    .customer-email { font-size: 0.78rem; color: #64748b; }
    .amount { font-weight: 800; color: #34d399; }

    .badge { padding: 0.3rem 0.8rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 700; white-space: nowrap; }
    .badge-pending   { background: rgba(251,191,36,0.15); color: #fbbf24; }
    .badge-completed { background: rgba(52,211,153,0.15); color: #34d399; }
    .badge-cancelled { background: rgba(248,113,113,0.15); color: #f87171; }

    .tracking-form { display: flex; gap: 0.5rem; align-items: center; }
    .tracking-input {
        padding: 0.45rem 0.75rem; background: rgba(255,255,255,0.07);
        border: 1px solid rgba(255,255,255,0.12); border-radius: 8px;
        color: white; font-size: 0.8rem; width: 140px; font-family: 'Inter',sans-serif;
    }
    .tracking-input::placeholder { color: #475569; }
    .tracking-input:focus { outline: none; border-color: #a78bfa; }

    .btn-update {
        padding: 0.45rem 0.85rem; background: rgba(167,139,250,0.15);
        border: 1px solid rgba(167,139,250,0.3); border-radius: 8px;
        color: #a78bfa; font-size: 0.78rem; font-weight: 600; cursor: pointer;
        white-space: nowrap; font-family: 'Inter',sans-serif; transition: all 0.2s;
    }
    .btn-update:hover { background: rgba(167,139,250,0.25); }

    .status-form select {
        padding: 0.4rem 0.7rem; background: rgba(255,255,255,0.07);
        border: 1px solid rgba(255,255,255,0.12); border-radius: 8px;
        color: white; font-size: 0.8rem; cursor: pointer; font-family: 'Inter',sans-serif;
    }
    .status-form select option { background: #1e293b; color: white; }
    .btn-status {
        padding: 0.4rem 0.7rem; background: rgba(96,165,250,0.15);
        border: 1px solid rgba(96,165,250,0.3); border-radius: 8px;
        color: #60a5fa; font-size: 0.75rem; font-weight: 600; cursor: pointer;
        font-family: 'Inter',sans-serif; transition: all 0.2s;
    }
    .btn-status:hover { background: rgba(96,165,250,0.25); }

    .empty-row td { text-align: center; padding: 3rem; color: #475569; }
    .date-cell { font-size: 0.78rem; color: #64748b; }

    /* Alert override for dark mode */
    .alert { font-size: 0.875rem; }
    .alert-success { background: rgba(52,211,153,0.1); color: #34d399; border-color: rgba(52,211,153,0.2); }
    .alert-danger  { background: rgba(248,113,113,0.1); color: #f87171; border-color: rgba(248,113,113,0.2); }

    @media(max-width: 900px) {
        table { font-size: 0.8rem; }
        td, thead th { padding: 0.75rem 0.75rem; }
        .tracking-input { width: 100px; }
    }
</style>
@endsection

@section('content')

<div class="admin-header">
    <div>
        <div class="admin-title">🛡 <span>Admin</span> Dashboard</div>
        <div class="admin-subtitle">HM Collection — Order Management</div>
    </div>
    <a href="{{ route('home') }}" class="btn btn-ghost" style="color:#94a3b8;border-color:rgba(255,255,255,0.1);">← Back to Store</a>
</div>

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card purple">
        <div class="stat-icon">📦</div>
        <div class="stat-num">{{ $totalOrders }}</div>
        <div class="stat-label">Total Orders</div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon">💰</div>
        <div class="stat-num">Rs. {{ number_format($totalRevenue, 0) }}</div>
        <div class="stat-label">Total Revenue</div>
    </div>
    <div class="stat-card orange">
        <div class="stat-icon">⏳</div>
        <div class="stat-num">{{ $pending }}</div>
        <div class="stat-label">Pending Orders</div>
    </div>
    <div class="stat-card blue">
        <div class="stat-icon">⌚</div>
        <div class="stat-num">{{ $totalWatches }}</div>
        <div class="stat-label">Total Watches</div>
    </div>
    <div class="stat-card red">
        <div class="stat-icon">👥</div>
        <div class="stat-num">{{ $totalUsers }}</div>
        <div class="stat-label">Customers</div>
    </div>
</div>

{{-- Orders Table --}}
<div class="panel">
    <div class="panel-header">
        <div class="panel-title">All Orders</div>
        <span style="font-size:0.8rem;color:#475569;">{{ $totalOrders }} total</span>
    </div>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Update Status</th>
                    <th>Tracking #</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td class="order-num">{{ $order->order_number }}</td>
                    <td class="date-cell">{{ $order->created_at->format('M d, Y') }}<br>{{ $order->created_at->format('h:i A') }}</td>
                    <td>
                        <div class="customer-name">{{ $order->shipping_name }}</div>
                        <div class="customer-email">{{ $order->user->email ?? 'N/A' }}</div>
                    </td>
                    <td class="amount">Rs. {{ number_format($order->total_amount, 0) }}</td>
                    <td>
                        <span class="badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.orders.status', $order->id) }}" class="status-form" style="display:flex;gap:0.4rem;align-items:center;">
                            @csrf
                            <select name="status">
                                <option value="pending"   {{ $order->status === 'pending'   ? 'selected' : '' }}>Pending</option>
                                <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                            <button type="submit" class="btn-status">Set</button>
                        </form>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.orders.tracking', $order->id) }}" class="tracking-form">
                            @csrf
                            <input type="text" name="tracking_number" class="tracking-input" value="{{ $order->tracking_number }}" placeholder="Enter tracking #">
                            <button type="submit" class="btn-update">Save</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr class="empty-row">
                    <td colspan="7">📭 No orders yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
