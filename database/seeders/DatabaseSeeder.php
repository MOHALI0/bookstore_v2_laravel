<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * ====================================================================
 * 315 COMP - Web Programming | Mini Project 2: Online Bookstore
 * College of Engineering & Computer Science - Jazan University
 * ====================================================================
 * Master Database Seeder
 * Seeds:
 *   1. Default Manager & Customer Accounts (manager, user1, user2)
 *   2. Academic Sample Books (via BookSeeder)
 *   3. Sample Historical Orders (for user1 & user2)
 * ====================================================================
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed default accounts (password for all seeded accounts: password123)
        $manager = User::updateOrCreate(
            ['email' => 'manager@bookstore.com'],
            [
                'name' => 'manager',
                'password' => Hash::make('password123'),
                'role' => 'manager',
            ]
        );

        $user1 = User::updateOrCreate(
            ['email' => 'user1@bookstore.com'],
            [
                'name' => 'user1',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        $user2 = User::updateOrCreate(
            ['email' => 'user2@bookstore.com'],
            [
                'name' => 'user2',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        // 2. Seed academic books catalog
        if (Book::count() === 0) {
            $this->call([
                BookSeeder::class,
            ]);
        }

        // 3. Seed sample historical orders matching schema_v2.sql
        if (Order::count() === 0) {
            $bookPhp = Book::where('title', 'Web Programming with PHP and MySQL')->first();
            $bookGatsby = Book::where('title', 'The Great Gatsby')->first();
            $bookCalc = Book::where('title', 'Calculus: Early Transcendentals')->first();

            if ($bookPhp && $bookGatsby) {
                $order1 = Order::create([
                    'user_id' => $user1->id,
                    'total_amount' => 130.00,
                    'status' => 'Completed',
                ]);

                OrderItem::create([
                    'order_id' => $order1->id,
                    'book_id' => $bookPhp->id,
                    'book_title' => $bookPhp->title,
                    'quantity' => 1,
                    'unit_price' => 85.00,
                    'subtotal' => 85.00,
                ]);

                OrderItem::create([
                    'order_id' => $order1->id,
                    'book_id' => $bookGatsby->id,
                    'book_title' => $bookGatsby->title,
                    'quantity' => 1,
                    'unit_price' => 45.00,
                    'subtotal' => 45.00,
                ]);
            }

            if ($bookCalc) {
                $order2 = Order::create([
                    'user_id' => $user2->id,
                    'total_amount' => 110.00,
                    'status' => 'Completed',
                ]);

                OrderItem::create([
                    'order_id' => $order2->id,
                    'book_id' => $bookCalc->id,
                    'book_title' => $bookCalc->title,
                    'quantity' => 1,
                    'unit_price' => 110.00,
                    'subtotal' => 110.00,
                ]);
            }
        }
    }
}
