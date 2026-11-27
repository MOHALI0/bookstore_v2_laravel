@extends('layouts.main')

@section('title', 'My Orders')

@section('content')
    <div class="catalog-header-bar">
        <div>
            <h2>📦 My Order History</h2>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.2rem;">
                Here are all textbook orders placed from your customer account.
            </p>
        </div>
        <a href="{{ route('books.index') }}" class="btn btn-primary btn-sm">
            🛒 Browse More Books
        </a>
    </div>

    @if($orders->isEmpty())
        <div class="empty-state">
            <h3>No past orders found</h3>
            <p>You haven't purchased any books yet. Check out our catalog to make your first order!</p>
            <div style="margin-top: 1rem;">
                <a href="{{ route('books.index') }}" class="btn btn-primary btn-sm">Browse Catalog</a>
            </div>
        </div>
    @else
        @foreach($orders as $order)
            <div class="table-card" style="margin-bottom: 2rem;">
                <div style="padding: 1rem 1.5rem; background: #f8fafc; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
                    <div>
                        <span style="font-weight: 700; font-size: 1.05rem;">
                            Order #ORD-{{ str_pad((string) $order->id, 5, '0', STR_PAD_LEFT) }}
                        </span>
                        <span style="color: var(--text-muted); font-size: 0.85rem; margin-left: 0.75rem;">
                            Placed on {{ $order->created_at?->format('M j, Y, g:i a') }}
                        </span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <span class="status-badge status-completed">
                            ● {{ $order->status }}
                        </span>
                        <strong style="color: var(--success); font-size: 1.1rem;">
                            ${{ number_format((float) $order->total_amount, 2) }}
                        </strong>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Book Title</th>
                                <th style="width: 100px; text-align: center;">Qty</th>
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
