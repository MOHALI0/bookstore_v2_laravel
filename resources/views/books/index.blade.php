@extends('layouts.main')

@section('title', 'Book Catalog')

@section('content')
    <!-- Flash Notifications (e.g. Access Denied or Welcome) -->
    @if(session('error'))
        <div class="alert alert-danger">
            <div>{{ session('error') }}</div>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            <div>{{ session('success') }}</div>
        </div>
    @endif

    <!-- 1. Welcome Hero Section -->
    <section class="hero-section">
        <h1>Welcome to the Online Bookstore</h1>
        <p>
            Browse textbook listings, filter by engineering/computing fields, calculate live selected costs,
            and place customer orders. Includes dual roles for Store Managers and Customers.
        </p>
        <div class="hero-stats">
            <div class="stat-item">
                Available Titles: <strong>{{ $totalCount }}</strong>
            </div>
            <div class="stat-item">
                Current User:
                <strong>
                    @auth
                        {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
                    @else
                        Guest (Not Logged In)
                    @endauth
                </strong>
            </div>
            <div class="stat-item">
                Course: <strong>315 COMP – Web Programming (2026–2027)</strong>
            </div>
        </div>
    </section>

    <!-- 2. Search Bar & Category Filter -->
    <div class="filter-card">
        <form method="GET" action="{{ route('books.index') }}" class="filter-form">
            <div class="search-group">
                <label for="search" class="input-label">🔍 Search Titles &amp; Authors</label>
                <input
                    type="text"
                    id="search"
                    name="search"
                    class="form-control"
                    placeholder="Search by book title or author..."
                    value="{{ $search }}"
                >
            </div>

            <div class="category-group">
                <label for="category" class="input-label">📂 Category Filter</label>
                <select id="category" name="category" class="form-select">
                    <option value="all">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat }}" {{ $selectedCategory === $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="align-self: flex-end; display: flex; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary">Filter</button>
                @if($search !== '' || ($selectedCategory !== '' && $selectedCategory !== 'all'))
                    <a href="{{ route('books.index') }}" class="btn btn-secondary">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <!-- 3. Catalog Header Bar -->
    <div class="catalog-header-bar">
        <h2>
            Available Books Catalog
            <span style="font-size: 0.92rem; font-weight: normal; color: var(--text-muted);">
                ({{ $books->count() }} {{ $books->count() === 1 ? 'book' : 'books' }} found)
            </span>
        </h2>
        <div style="font-size: 0.85rem; color: var(--text-muted);">
            Check items below to calculate the live total price and checkout
        </div>
    </div>

    <!-- 4. Responsive Book Card Grid -->
    @if($books->isEmpty())
        <div class="empty-state">
            <h3>No books found</h3>
            <p>No books matched your criteria. Try adjusting search filters.</p>
            <div style="margin-top: 1rem;">
                <a href="{{ route('books.index') }}" class="btn btn-secondary btn-sm">Clear Filter</a>
                @if(auth()->check() && auth()->user()->isManager())
                    <a href="{{ route('books.create') }}" class="btn btn-primary btn-sm">Add New Book</a>
                @endif
            </div>
        </div>
    @else
        <form method="GET" action="{{ route('checkout.show') }}" id="selected-checkout-form">
            <div id="selected-books-hidden-inputs"></div>

            <div class="book-grid">
                @foreach($books as $book)
                    @php
                        $catSlug = strtolower(str_replace(' ', '-', $book->category));
                        $isInStock = $book->quantity > 0;
                    @endphp
                    <article class="book-card">
                        <div>
                            <div class="card-top">
                                <span class="category-badge {{ $catSlug }}">
                                    {{ $book->category }}
                                </span>

                                <label class="card-select-label" title="{{ $isInStock ? 'Select to calculate total & purchase' : 'Out of stock' }}">
                                    <input
                                        type="checkbox"
                                        class="card-select-checkbox"
                                        data-price="{{ $book->price }}"
                                        data-book-id="{{ $book->id }}"
                                        {{ !$isInStock ? 'disabled' : '' }}
                                        aria-label="Select {{ $book->title }}"
                                    >
                                    <span>{{ $isInStock ? 'Select' : 'Sold Out' }}</span>
                                </label>
                            </div>

                            <h3 class="book-title">{{ $book->title }}</h3>

                            <p class="book-author">
                                <span>✍️ {{ $book->author }}</span>
                            </p>
                        </div>

                        <div class="book-meta">
                            <div>
                                <div class="book-price">${{ number_format((float) $book->price, 2) }}</div>
                                <span class="stock-indicator {{ $isInStock ? 'stock-in' : 'stock-out' }}">
                                    @if($isInStock)
                                        ● In Stock ({{ $book->quantity }} available)
                                    @else
                                        ✕ Out of Stock
                                    @endif
                                </span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- 5. Selected Books Total Price & Purchase Bar -->
            <div class="total-calculator-bar" id="total-calculator-bar">
                <div class="total-calc-info">
                    <div>
                        Selected Books: <strong id="selected-total-count">0</strong>
                    </div>
                    <div>
                        Calculated Total: <span class="total-calc-amount" id="selected-total-amount">$0.00</span>
                    </div>
                </div>

                <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                    <button type="button" class="btn btn-secondary btn-sm" id="clear-selection-btn">
                        Clear Selection
                    </button>
                    <button type="button" class="btn btn-secondary btn-sm" id="select-all-btn">
                        Select All In-Stock
                    </button>
                    <button
                        type="submit"
                        class="btn btn-success"
                        id="checkout-btn"
                        style="opacity: 0.5; pointer-events: none;"
                        title="Proceed to checkout with selected books"
                    >
                        🛒 Proceed to Checkout
                    </button>
                </div>
            </div>
        </form>
    @endif
@endsection
