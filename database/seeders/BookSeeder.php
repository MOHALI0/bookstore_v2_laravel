<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

/**
 * ====================================================================
 * 315 COMP - Web Programming | Mini Project 2: Online Bookstore
 * College of Engineering & Computer Science - Jazan University
 * ====================================================================
 * Seeder: BookSeeder (Ch8 - Seeders)
 *
 * Populates the 'books' table with initial academic sample books
 * for catalog browsing, searching, and managing.
 * ====================================================================
 */
class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sampleBooks = [
            [
                'title' => 'Web Programming with PHP and MySQL',
                'author' => 'Dr. Akram Alkadi',
                'category' => 'Computer Science',
                'price' => 85.00,
                'quantity' => 15,
            ],
            [
                'title' => 'Clean Code: A Handbook of Agile Craftsmanship',
                'author' => 'Robert C. Martin',
                'category' => 'Computer Science',
                'price' => 120.50,
                'quantity' => 8,
            ],
            [
                'title' => 'Introduction to Algorithms',
                'author' => 'Thomas H. Cormen',
                'category' => 'Computer Science',
                'price' => 195.00,
                'quantity' => 5,
            ],
            [
                'title' => 'Software Engineering: A Practitioner Approach',
                'author' => 'Roger S. Pressman',
                'category' => 'Engineering',
                'price' => 145.00,
                'quantity' => 10,
            ],
            [
                'title' => 'Digital Design and Computer Architecture',
                'author' => 'David Harris & Sarah Harris',
                'category' => 'Engineering',
                'price' => 130.00,
                'quantity' => 7,
            ],
            [
                'title' => 'Calculus: Early Transcendentals',
                'author' => 'James Stewart',
                'category' => 'Mathematics',
                'price' => 110.00,
                'quantity' => 12,
            ],
            [
                'title' => 'Discrete Mathematics and Its Applications',
                'author' => 'Kenneth H. Rosen',
                'category' => 'Mathematics',
                'price' => 125.00,
                'quantity' => 6,
            ],
            [
                'title' => 'University Physics with Modern Physics',
                'author' => 'Hugh D. Young',
                'category' => 'Science',
                'price' => 160.00,
                'quantity' => 4,
            ],
            [
                'title' => 'Principles of Artificial Intelligence',
                'author' => 'Stuart Russell & Peter Norvig',
                'category' => 'Computer Science',
                'price' => 175.50,
                'quantity' => 9,
            ],
            [
                'title' => 'The Great Gatsby',
                'author' => 'F. Scott Fitzgerald',
                'category' => 'Literature',
                'price' => 45.00,
                'quantity' => 20,
            ],
        ];

        foreach ($sampleBooks as $bookData) {
            Book::create($bookData);
        }
    }
}
