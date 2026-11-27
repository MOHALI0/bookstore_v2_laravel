<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

/**
 * ====================================================================
 * 315 COMP - Web Programming | Mini Project 2: Online Bookstore
 * College of Engineering & Computer Science - Jazan University
 * ====================================================================
 * Controller: BookController
 * Handles public catalog browsing/filtering and Manager-only Book CRUD.
 * ====================================================================
 */
class BookController extends Controller
{
    /**
     * Master list of book categories.
     *
     * @var array<string>
     */
    protected array $categories = [
        'Computer Science',
        'Engineering',
        'Mathematics',
        'Science',
        'Literature',
    ];

    /**
     * Display the Home / Book Catalog page with search and category filtering.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $category = trim((string) $request->query('category', ''));

        $query = Book::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
            });
        }

        if ($category !== '' && $category !== 'all') {
            $query->where('category', $category);
        }

        $books = $query->orderBy('id', 'desc')->get();
        $totalCount = Book::count();

        return view('books.index', [
            'books' => $books,
            'categories' => $this->categories,
            'search' => $search,
            'selectedCategory' => $category,
            'totalCount' => $totalCount,
        ]);
    }

    /**
     * Display the Manager-only Books Inventory table.
     */
    public function manage()
    {
        $books = Book::orderBy('id', 'desc')->get();

        return view('books.manage', [
            'books' => $books,
        ]);
    }

    /**
     * Show the form for creating a new book (Manager only).
     */
    public function create()
    {
        return view('books.create', [
            'categories' => $this->categories,
        ]);
    }

    /**
     * Store a newly created book in storage (Manager only).
     */
    public function store(Request $request)
    {
        $validated = $this->validateBook($request);
        Book::create($validated);

        return redirect()
            ->route('books.manage')
            ->with('success', 'New book "' . $validated['title'] . '" was successfully added to inventory.');
    }

    /**
     * Show the form for editing the specified book (Manager only).
     */
    public function edit($id)
    {
        $book = Book::find($id);
        if (!$book) {
            return redirect()
                ->route('books.manage')
                ->with('error', 'The requested book could not be found.');
        }

        return view('books.edit', [
            'book' => $book,
            'categories' => $this->categories,
        ]);
    }

    /**
     * Update the specified book in storage (Manager only).
     */
    public function update(Request $request, $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return redirect()
                ->route('books.manage')
                ->with('error', 'The requested book could not be found.');
        }

        $validated = $this->validateBook($request);
        $book->update($validated);

        return redirect()
            ->route('books.manage')
            ->with('success', 'Book "' . $book->title . '" was successfully updated.');
    }

    /**
     * Remove the specified book from storage (Manager only).
     */
    public function destroy($id)
    {
        $book = Book::find($id);
        if (!$book) {
            return redirect()
                ->route('books.manage')
                ->with('error', 'The requested book could not be found.');
        }

        $title = $book->title;
        $book->delete();

        return redirect()
            ->route('books.manage')
            ->with('success', 'Book "' . $title . '" was successfully deleted from inventory.');
    }

    /**
     * Shared server-side validation rules for adding and updating books.
     *
     * @return array<string, mixed>
     */
    private function validateBook(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category' => 'required|string|in:' . implode(',', $this->categories),
            'price' => 'required|numeric|gt:0',
            'quantity' => 'required|integer|min:0',
        ], [
            'title.required' => 'Book Title is required.',
            'author.required' => 'Author name is required.',
            'category.required' => 'Please select a valid Category.',
            'category.in' => 'Please select a valid Category from the list.',
            'price.required' => 'Price is required.',
            'price.numeric' => 'Price must be a valid positive number greater than 0.00.',
            'price.gt' => 'Price must be a valid positive number greater than 0.00.',
            'quantity.required' => 'Quantity is required.',
            'quantity.integer' => 'Quantity must be a valid non-negative integer (0 or more).',
            'quantity.min' => 'Quantity must be a valid non-negative integer (0 or more).',
        ]);
    }
}
