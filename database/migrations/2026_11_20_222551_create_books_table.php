<?php
/**
 * ====================================================================
 * 315 COMP - Web Programming | Mini Project 2: Online Bookstore
 * College of Engineering & Computer Science - Jazan University
 * ====================================================================
 * Migration: Create Books Table (Ch8 - Migrations)
 * Table: books
 * Columns: id, title, author, category, price, quantity, timestamps
 * ====================================================================
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations to create the 'books' table.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();                                 // Auto-incrementing primary key
            $table->string('title');                      // Book Title
            $table->string('author');                     // Author Name
            $table->string('category');                   // Genre / Category
            $table->decimal('price', 10, 2);              // Price with 2 decimal precision
            $table->integer('quantity')->default(0);       // Stock quantity available
            $table->timestamps();                         // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
