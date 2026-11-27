@extends('layouts.main')

@section('title', 'Checkout Order')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    <div class="catalog-header-bar">
        <div>
            <h2>🛒 Review &amp; Checkout Order</h2>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.2rem;">
                Review your selected books, adjust quantities, and confirm your order.
            </p>
        </div>
        <a href="{{ route('books.index') }}" class="btn btn-secondary btn-sm">
            ← Back to Catalog
        </a>
    </div>

    <!-- Error Messages -->
    @if($errors->any())
        <div class="alert alert-danger">
            <div>
                <div class="alert-title">⚠️ Order could not be completed:</div>
                <ul>
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('checkout.store') }}" id="checkout-form">
        @csrf

        <div class="table-card">
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Book Title</th>
                            <th>Author</th>
                            <th style="width: 110px;">Unit Price</th>
                            <th style="width: 140px;">Quantity</th>
                            <th style="width: 120px; text-align: right;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $initialGrandTotal = 0.0; @endphp
                        @foreach($selectedBooks as $book)
                            @php
                                $uPrice = (float) $book->price;
                                $stock = (int) $book->quantity;
                                $initialQty = (int) old("quantities.{$book->id}", 1);
                                $sub = $uPrice * $initialQty;
                                $initialGrandTotal += $sub;
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $book->title }}</strong>
                                    <input type="hidden" name="book_ids[]" value="{{ $book->id }}">
                                    <div style="font-size: 0.8rem; color: var(--text-muted);">
                                        Category: {{ $book->category }}
                                    </div>
                                </td>
                                <td>{{ $book->author }}</td>
                                <td style="font-weight: 600; color: var(--success);">
                                    ${{ number_format($uPrice, 2) }}
                                </td>
                                <td>
                                    <input
                                        type="number"
                                        name="quantities[{{ $book->id }}]"
                                        class="form-control checkout-qty-input"
                                        data-book-id="{{ $book->id }}"
                                        data-unit-price="{{ $uPrice }}"
                                        min="1"
                                        max="{{ max(1, $stock) }}"
                                        value="{{ $initialQty }}"
                                        style="max-width: 90px;"
                                        required
                                    >
                                    <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.2rem;">
                                        Max: {{ $stock }} available
                                    </div>
                                </td>
                                <td style="text-align: right; font-weight: 700; color: var(--text-main);" id="subtotal-{{ $book->id }}">
                                    ${{ number_format($sub, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background-color: #f8fafc; font-size: 1.1rem;">
                            <td colspan="4" style="text-align: right; font-weight: 700; padding: 1rem 1.2rem;">
                                Total Amount:
                            </td>
                            <td style="text-align: right; font-weight: 800; color: var(--success); padding: 1rem 1.2rem;" id="checkout-grand-total">
                                ${{ number_format($initialGrandTotal, 2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Customer Information Card -->
        <div class="form-container-card" style="max-width: 100%; margin-top: 1.5rem;">
            <div class="form-header" style="margin-bottom: 1rem;">
                <h3>Customer Information</h3>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Customer Name</label>
                    <input type="text" class="form-control" value="{{ auth()->user()->name }}" disabled>
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" class="form-control" value="{{ auth()->user()->email }}" disabled>
                </div>
            </div>

            <div class="form-buttons" style="justify-content: flex-end;">
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
                <button type="submit" class="btn btn-success" style="padding: 0.75rem 2rem; font-size: 1rem;">
                    ✅ Confirm &amp; Place Order
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
