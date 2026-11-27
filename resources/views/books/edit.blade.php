@extends('layouts.main')

@section('title', 'Edit Book')

@section('content')
<div class="form-container-card">
    <div class="form-header">
        <h2>✏️ Edit Book #{{ $book->id }}</h2>
        <p>Update title, pricing, or stock quantities.</p>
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

    <!-- Edit Book Form -->
    <form method="POST" action="{{ route('books.update', $book->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Book Title <span style="color: var(--danger);">*</span></label>
            <input
                type="text"
                id="title"
                name="title"
                class="form-control"
                value="{{ old('title', $book->title) }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="author">Author Name <span style="color: var(--danger);">*</span></label>
            <input
                type="text"
                id="author"
                name="author"
                class="form-control"
                value="{{ old('author', $book->author) }}"
                required
            >
        </div>

        <div class="form-group">
            <label for="category">Category <span style="color: var(--danger);">*</span></label>
            <select id="category" name="category" class="form-select" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ old('category', $book->category) === $cat ? 'selected' : '' }}>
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
                    value="{{ old('price', $book->price) }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="quantity">Quantity in Stock <span style="color: var(--danger);">*</span></label>
                <input
                    type="number"
                    id="quantity"
                    name="quantity"
                    class="form-control"
                    min="0"
                    step="1"
                    value="{{ old('quantity', $book->quantity) }}"
                    required
                >
            </div>
        </div>

        <div class="form-buttons">
            <button type="submit" class="btn btn-primary">
                💾 Save Changes
            </button>
            <a href="{{ route('books.manage') }}" class="btn btn-secondary">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
