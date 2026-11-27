@extends('layouts.main')

@section('title', 'Manage Books Inventory')

@section('content')
    <div class="catalog-header-bar">
        <div>
            <h2>⚙️ Manage Books Inventory</h2>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.2rem;">
                Manager administrative dashboard to track quantities, edit titles, and remove records.
            </p>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <a href="{{ route('manager.orders') }}" class="btn btn-secondary btn-sm">
                📋 View Customer Orders
            </a>
            <a href="{{ route('books.create') }}" class="btn btn-primary btn-sm">
                ➕ Add New Book
            </a>
        </div>
    </div>

    <!-- Flash Notifications -->
    @if(session('success'))
        <div class="alert alert-success">
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <div>{{ session('error') }}</div>
        </div>
    @endif

    <!-- Books Table -->
    <div class="table-card">
        @if($books->isEmpty())
            <div class="empty-state">
                <h3>No books in inventory</h3>
                <p>Your bookstore database has no records yet.</p>
                <div style="margin-top: 1rem;">
                    <a href="{{ route('books.create') }}" class="btn btn-primary btn-sm">Add First Book</a>
                </div>
            </div>
        @else
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th style="width: 60px;">ID</th>
                            <th>Book Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th style="width: 170px; text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($books as $book)
                            @php
                                $catSlug = strtolower(str_replace(' ', '-', $book->category));
                                $inStock = $book->quantity > 0;
                            @endphp
                            <tr>
                                <td>#{{ $book->id }}</td>
                                <td><strong>{{ $book->title }}</strong></td>
                                <td>{{ $book->author }}</td>
                                <td>
                                    <span class="category-badge {{ $catSlug }}">
                                        {{ $book->category }}
                                    </span>
                                </td>
                                <td style="font-weight: 700; color: var(--success);">
                                    ${{ number_format((float) $book->price, 2) }}
                                </td>
                                <td>
                                    <span class="quantity-badge {{ $inStock ? 'in-stock' : 'out-stock' }}">
                                        {{ $book->quantity }} in stock
                                    </span>
                                </td>
                                <td style="text-align: center;">
                                    <div style="display: flex; gap: 0.4rem; justify-content: center;">
                                        <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning btn-sm">
                                            ✏️ Edit
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('books.destroy', $book->id) }}"
                                            class="delete-book-form"
                                            data-book-title="{{ $book->title }}"
                                            style="display: inline;"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                🗑️ Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
