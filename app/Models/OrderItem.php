<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * ====================================================================
 * 315 COMP - Web Programming | Mini Project 2: Online Bookstore
 * College of Engineering & Computer Science - Jazan University
 * ====================================================================
 * Model: OrderItem
 * Represents individual book line items inside an order.
 * ====================================================================
 */
class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'book_id',
        'book_title',
        'quantity',
        'unit_price',
        'subtotal',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    /**
     * Parent order for this line item.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Book referenced by this line item.
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}
