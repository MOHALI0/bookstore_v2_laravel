<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * ====================================================================
 * 315 COMP - Web Programming | Mini Project 2: Online Bookstore
 * College of Engineering & Computer Science - Jazan University
 * ====================================================================
 * Controller: CheckoutController
 * Handles Customer checkout review, transactional stock deduction,
 * order confirmation receipt, and customer personal order history.
 * ====================================================================
 */
class CheckoutController extends Controller
{
    /**
     * Display the Checkout Order Review page for selected books.
     */
    public function show(Request $request)
    {
        $bookIds = $this->extractBookIds($request);
        if (empty($bookIds)) {
            return redirect()->route('books.index');
        }

        $selectedBooks = Book::whereIn('id', $bookIds)->get();
        if ($selectedBooks->isEmpty()) {
            return redirect()->route('books.index');
        }

        return view('checkout.show', [
            'selectedBooks' => $selectedBooks,
        ]);
    }

    /**
     * Validate stock and place a customer order inside a DB transaction.
     */
    public function placeOrder(Request $request)
    {
        $bookIds = $this->extractBookIds($request);
        if (empty($bookIds)) {
            return redirect()->route('books.index');
        }

        $quantities = $request->input('quantities', []);
        $selectedBooks = Book::whereIn('id', $bookIds)->get();

        if ($selectedBooks->isEmpty()) {
            return redirect()->route('books.index');
        }

        $errors = [];
        $itemsToSave = [];
        $calculatedTotal = 0.0;

        foreach ($selectedBooks as $book) {
            $qty = isset($quantities[$book->id]) ? (int) $quantities[$book->id] : 1;

            if ($qty < 1) {
                $errors[] = 'Quantity for "' . $book->title . '" must be at least 1.';
                continue;
            }

            if ($qty > $book->quantity) {
                $errors[] = 'Insufficient stock for "' . $book->title . '". Only ' . $book->quantity . ' available.';
                continue;
            }

            $unitPrice = (float) $book->price;
            $subtotal = $unitPrice * $qty;
            $calculatedTotal += $subtotal;

            $itemsToSave[] = [
                'book' => $book,
                'quantity' => $qty,
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
            ];
        }

        if (!empty($errors)) {
            return back()->withInput()->withErrors($errors);
        }

        try {
            $order = DB::transaction(function () use ($itemsToSave, $calculatedTotal) {
                $newOrder = Order::create([
                    'user_id' => Auth::id(),
                    'total_amount' => $calculatedTotal,
                    'status' => 'Completed',
                ]);

                foreach ($itemsToSave as $item) {
                    /** @var Book $book */
                    $book = $item['book'];

                    // Atomic conditional decrement to prevent negative stock race conditions
                    $affected = Book::where('id', $book->id)
                        ->where('quantity', '>=', $item['quantity'])
                        ->decrement('quantity', $item['quantity']);

                    if ($affected === 0) {
                        throw new \RuntimeException('Stock deduction failed for ' . $book->title . '. Insufficient quantity.');
                    }

                    OrderItem::create([
                        'order_id' => $newOrder->id,
                        'book_id' => $book->id,
                        'book_title' => $book->title,
                        'quantity' => $item['quantity'],
                        'unit_price' => $item['unit_price'],
                        'subtotal' => $item['subtotal'],
                    ]);
                }

                return $newOrder;
            });

            return redirect()->route('orders.success', $order);
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['checkout' => 'Order placement failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the Order Confirmation / Invoice Receipt page.
     */
    public function success(Order $order)
    {
        $user = Auth::user();
        if (!$user->isManager() && $order->user_id !== $user->id) {
            return redirect()
                ->route('books.index')
                ->with('error', '⛔ Access Denied: You can only view your own orders.');
        }

        $order->load(['user', 'items']);

        return view('checkout.success', [
            'order' => $order,
        ]);
    }

    /**
     * Display the logged-in customer's personal order history.
     */
    public function myOrders()
    {
        $orders = Order::with('items')
            ->where('user_id', Auth::id())
            ->orderByDesc('id')
            ->get();

        return view('orders.my_orders', [
            'orders' => $orders,
        ]);
    }

    /**
     * Extract and sanitize positive integer book IDs from request inputs.
     *
     * @return array<int>
     */
    private function extractBookIds(Request $request): array
    {
        $raw = $request->input('book_ids');
        if (is_array($raw)) {
            $ids = array_map('intval', $raw);
        } elseif ($request->filled('book_id')) {
            $ids = [(int) $request->input('book_id')];
        } else {
            $ids = [];
        }

        return array_values(array_filter(array_unique($ids), fn (int $id) => $id > 0));
    }
}
