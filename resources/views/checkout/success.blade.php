@extends('layouts.main')

@section('title', 'Order Confirmation')

@section('content')
<div style="max-width: 750px; margin: 0 auto;">
    <div class="alert alert-success" style="padding: 1.5rem; text-align: center;">
        <h2 style="color: #065f46; margin-bottom: 0.4rem;">🎉 Order Placed Successfully!</h2>
        <p>Thank you for your purchase. Your order has been recorded in the database and stock has been updated.</p>
    </div>

    <div class="table-card" style="padding: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--border); padding-bottom: 1.25rem; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
            <div>
                <h3 style="font-size: 1.4rem;">Invoice #ORD-{{ str_pad((string) $order->id, 5, '0', STR_PAD_LEFT) }}</h3>
                <div style="color: var(--text-muted); font-size: 0.88rem; margin-top: 0.2rem;">
                    Date: {{ $order->created_at?->format('F j, Y, g:i a') }}
                </div>
            </div>
            <div>
                <span class="status-badge status-completed">
                    ● {{ $order->status }}
                </span>
            </div>
        </div>

        <div style="margin-bottom: 1.5rem; font-size: 0.92rem;">
            <strong>Customer:</strong> {{ $order->user?->name }} ({{ $order->user?->email }})
        </div>

        <table class="custom-table" style="margin-bottom: 1.5rem;">
            <thead>
                <tr>
                    <th>Item Description</th>
                    <th style="width: 100px; text-align: center;">Qty</th>
                    <th style="width: 120px; text-align: right;">Unit Price</th>
                    <th style="width: 120px; text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td><strong>{{ $item->book_title }}</strong></td>
                        <td style="text-align: center;">{{ $item->quantity }}</td>
                        <td style="text-align: right; color: var(--text-muted);">${{ number_format((float) $item->unit_price, 2) }}</td>
                        <td style="text-align: right; font-weight: 700;">${{ number_format((float) $item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background: #f8fafc; font-size: 1.15rem;">
                    <td colspan="3" style="text-align: right; font-weight: 700;">Total Paid:</td>
                    <td style="text-align: right; font-weight: 800; color: var(--success);">${{ number_format((float) $order->total_amount, 2) }}</td>
                </tr>
            </tfoot>
        </table>

        <div style="display: flex; gap: 0.75rem; justify-content: flex-end; flex-wrap: wrap;">
            <a href="{{ route('books.index') }}" class="btn btn-secondary">
                ← Back to Catalog
            </a>
            <a href="{{ route('orders.mine') }}" class="btn btn-primary">
                📦 View All My Orders
            </a>
        </div>
    </div>
</div>
@endsection
