@extends('layouts.main')

@section('title', 'Add Book')

@section('content')
<div class="form-container-card">
    <div class="form-header">
        <h2>➕ Add New Book (Manager)</h2>
        <p>Register a new title into the bookstore catalog.</p>
    </div>

    <!-- Error Messages -->
    @if($errors->any())
        <div class="alert alert-danger">
            <div>
                <div class="alert-title">⚠️ Please fix the following errors:</div>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Add Book Form -->
    <form method="POST" action="{{ route('books.store') }}" id="book-form">
        @csrf

        <div class="form-group">
            <label for="title">Book Title <span style="color: var(--danger);">*</span></label>
            <input
                type="text"
                id="title"
                name="title"
                class="form-control"
                placeholder="e.g., Operating System Concepts"
                value="{{ old('title') }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="author">Author <span style="color: var(--danger);">*</span></label>
            <input
                type="text"
                id="author"
                name="author"
                class="form-control"
                placeholder="e.g., Abraham Silberschatz"
                value="{{ old('author') }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="category">Category <span style="color: var(--danger);">*</span></label>
            <select id="category" name="category" class="form-select" required>
                <option value="">-- Select Category --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ old('category') === $cat ? 'selected' : '' }}>
                        {{ $cat }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="price">Price ($) <span style="color: var(--danger);">*</span></label>
                <input
                    type="number"
                    id="price"
                    name="price"
                    class="form-control"
                    step="0.01"
                    min="0.01"
                    placeholder="e.g., 95.00"
                    value="{{ old('price') }}"
                    required
                >
                <div class="form-hint">Must be a positive number greater than $0.00.</div>
            </div>

            <div class="form-group">
                <label for="quantity">Quantity <span style="color: var(--danger);">*</span></label>
                <input
                    type="number"
                    id="quantity"
                    name="quantity"
                    class="form-control"
                    min="0"
                    step="1"
                    value="{{ old('quantity', 1) }}"
                    required
                >
                <div class="form-hint">Available inventory count (0 or more).</div>
            </div>
        </div>

        <div class="form-buttons">
            <button type="submit" class="btn btn-primary">
                ➕ Add Book
            </button>
            <button type="reset" class="btn btn-secondary">
                🔄 Reset
            </button>
            <a href="{{ route('books.manage') }}" class="btn btn-secondary" style="margin-left: auto;">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
