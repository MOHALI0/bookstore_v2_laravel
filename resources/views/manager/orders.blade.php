@extends('layouts.main')

@section('title', 'Customer Orders')

@section('content')
    <div class="catalog-header-bar">
        <div>
            <h2>📋 Customer Orders &amp; Sales</h2>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.2rem;">
                Full history of all customer purchases, order items, and revenue.
            </p>
        </div>
        <div style="font-size: 0.95rem;">
            Total Orders: <strong>{{ $orders->count() }}</strong> |
            Total Sales: <strong style="color: var(--success); font-size: 1.15rem;">${{ number_format((float) $totalRevenue, 2) }}</strong>
        </div>
    </div>

    @if($orders->isEmpty())
        <div class="empty-state">
            <h3>No customer orders placed yet</h3>
            <p>When customers purchase books through the checkout page, orders will be recorded here.</p>
        </div>
    @else
        @foreach($orders as $order)
            <div class="table-card" style="margin-bottom: 2rem;">
                <div style="padding: 1.1rem 1.5rem; background: #f8fafc; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
                    <div>
                        <span style="font-size: 1.1rem; font-weight: 700;">
                            Order #ORD-{{ str_pad((string) $order->id, 5, '0', STR_PAD_LEFT) }}
                        </span>
                        <span style="color: var(--text-muted); font-size: 0.88rem; margin-left: 0.75rem;">
                            Placed on {{ $order->created_at?->format('F j, Y, g:i a') }}
                        </span>
                        <div style="font-size: 0.88rem; color: var(--text-main); margin-top: 0.25rem;">
                            <strong>Customer:</strong> {{ $order->user?->name }}
                            (<code>{{ $order->user?->email }}</code>)
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <span class="status-badge status-completed">
                            ● {{ $order->status }}
                        </span>
                        <strong style="font-size: 1.25rem; color: var(--success);">
                            ${{ number_format((float) $order->total_amount, 2) }}
                        </strong>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Book Title</th>
                                <th style="width: 100px; text-align: center;">Quantity</th>
                                <th style="width: 130px; text-align: right;">Unit Price</th>
                                <th style="width: 130px; text-align: right;">Line Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td><strong>{{ $item->book_title }}</strong></td>
                                    <td style="text-align: center;">{{ $item->quantity }}</td>
                                    <td style="text-align: right; color: var(--text-muted);">
                                        ${{ number_format((float) $item->unit_price, 2) }}
                                    </td>
                                    <td style="text-align: right; font-weight: 700;">
                                        ${{ number_format((float) $item->subtotal, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    @endif
@endsection
