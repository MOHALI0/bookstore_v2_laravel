<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * ====================================================================
 * 315 COMP - Web Programming | Mini Project 2: Online Bookstore
 * Comprehensive Feature Tests for Role-Based Laravel Edition
 * ====================================================================
 */
class BookstoreFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function createManager(): User
    {
        return User::create([
            'name' => 'manager',
            'email' => 'manager@bookstore.com',
            'password' => Hash::make('password123'),
            'role' => 'manager',
        ]);
    }

    private function createCustomer(string $name = 'user1', string $email = 'user1@bookstore.com'): User
    {
        return User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);
    }

    public function test_catalog_page_displays_books_and_filters(): void
    {
        Book::create([
            'title' => 'Software Engineering Test Book',
            'author' => 'Test Author',
            'category' => 'Engineering',
            'price' => 99.50,
            'quantity' => 10,
        ]);

        Book::create([
            'title' => 'The Great Gatsby',
            'author' => 'F. Scott Fitzgerald',
            'category' => 'Literature',
            'price' => 45.00,
            'quantity' => 5,
        ]);

        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Software Engineering Test Book');
        $response->assertSee('The Great Gatsby');

        $filtered = $this->get('/?search=Engineering&category=Engineering');
        $filtered->assertStatus(200);
        $filtered->assertSee('Software Engineering Test Book');
        $filtered->assertDontSee('The Great Gatsby');
    }

    public function test_manager_and_customer_can_login_and_logout(): void
    {
        $this->createManager();
        $this->createCustomer();

        // Manager login redirects to inventory dashboard
        $resManager = $this->post('/login', [
            'email' => 'manager@bookstore.com',
            'password' => 'password123',
        ]);
        $resManager->assertRedirect('/books/manage');
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        // Customer login redirects to catalog
        $resUser = $this->post('/login', [
            'email' => 'user1@bookstore.com',
            'password' => 'password123',
        ]);
        $resUser->assertRedirect('/');
        $this->assertAuthenticated();
    }

    public function test_customer_registration_creates_user_role_and_logs_in(): void
    {
        $response = $this->post('/register', [
            'name' => 'new_student',
            'email' => 'student@jazanu.edu.sa',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'new_student',
            'email' => 'student@jazanu.edu.sa',
            'role' => 'user',
        ]);
    }

    public function test_guests_and_customers_are_blocked_from_manager_routes(): void
    {
        $customer = $this->createCustomer();
        $book = Book::create([
            'title' => 'Protected Book',
            'author' => 'Author A',
            'category' => 'Computer Science',
            'price' => 80.00,
            'quantity' => 5,
        ]);

        // Guests redirected to login
        $this->get('/books/manage')->assertRedirect('/login');
        $this->get('/books/create')->assertRedirect('/login');
        $this->get('/manager/users')->assertRedirect('/login');
        $this->get('/manager/orders')->assertRedirect('/login');
        $this->get('/checkout?book_ids[]=' . $book->id)->assertRedirect('/login');

        // Authenticated Customer blocked from Manager pages & actions
        $this->actingAs($customer);
        $this->get('/books/manage')->assertRedirect('/');
        $this->get('/books/create')->assertRedirect('/');
        $this->get('/manager/users')->assertRedirect('/');
        $this->get('/manager/orders')->assertRedirect('/');
        $this->post('/books', [
            'title' => 'Unauthorized',
            'author' => 'Hacker',
            'category' => 'Science',
            'price' => 10,
            'quantity' => 1,
        ])->assertRedirect('/');

        $this->delete('/books/' . $book->id)->assertRedirect('/');
        $this->assertDatabaseHas('books', ['id' => $book->id]);
    }

    public function test_manager_can_perform_full_book_crud_with_validation(): void
    {
        $manager = $this->createManager();
        $this->actingAs($manager);

        // Create validation failure
        $this->post('/books', [
            'title' => '',
            'author' => '',
            'category' => '',
            'price' => -10,
            'quantity' => -5,
        ])->assertSessionHasErrors(['title', 'author', 'category', 'price', 'quantity']);

        // Create valid book
        $this->post('/books', [
            'title' => 'Discrete Math Reference',
            'author' => 'Dr. Smith',
            'category' => 'Mathematics',
            'price' => 115.00,
            'quantity' => 5,
        ])->assertRedirect('/books/manage');

        $book = Book::where('title', 'Discrete Math Reference')->firstOrFail();

        // Update book
        $this->put('/books/' . $book->id, [
            'title' => 'Discrete Math Revised',
            'author' => 'Dr. Smith',
            'category' => 'Mathematics',
            'price' => 125.00,
            'quantity' => 8,
        ])->assertRedirect('/books/manage');

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'title' => 'Discrete Math Revised',
            'quantity' => 8,
        ]);

        // Delete book
        $this->delete('/books/' . $book->id)->assertRedirect('/books/manage');
        $this->assertDatabaseMissing('books', ['id' => $book->id]);
    }

    public function test_customer_checkout_creates_order_and_decrements_stock(): void
    {
        $customer = $this->createCustomer();
        $book = Book::create([
            'title' => 'Algorithms Book',
            'author' => 'Cormen',
            'category' => 'Computer Science',
            'price' => 100.00,
            'quantity' => 5,
        ]);

        $this->actingAs($customer);

        // View checkout page
        $this->get('/checkout?book_ids[]=' . $book->id)
            ->assertStatus(200)
            ->assertSee('Algorithms Book');

        // Exceeding stock fails cleanly without modifying stock
        $this->post('/checkout', [
            'book_ids' => [$book->id],
            'quantities' => [$book->id => 10],
        ])->assertSessionHasErrors();

        $this->assertDatabaseHas('books', ['id' => $book->id, 'quantity' => 5]);

        // Valid purchase succeeds and decrements stock
        $res = $this->post('/checkout', [
            'book_ids' => [$book->id],
            'quantities' => [$book->id => 2],
        ]);

        $order = Order::firstOrFail();
        $res->assertRedirect('/orders/' . $order->id . '/success');

        $this->assertDatabaseHas('books', ['id' => $book->id, 'quantity' => 3]);
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'user_id' => $customer->id,
            'total_amount' => 200.00,
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'book_id' => $book->id,
            'quantity' => 2,
            'subtotal' => 200.00,
        ]);

        // Customer order history shows order
        $this->get('/my-orders')
            ->assertStatus(200)
            ->assertSee('Algorithms Book')
            ->assertSee('200.00');
    }

    public function test_manager_can_view_users_and_customer_orders(): void
    {
        $this->seed(DatabaseSeeder::class);
        $manager = User::where('email', 'manager@bookstore.com')->firstOrFail();

        $this->actingAs($manager);

        $this->get('/manager/users')
            ->assertStatus(200)
            ->assertSee('manager@bookstore.com')
            ->assertSee('user1@bookstore.com')
            ->assertSee('user2@bookstore.com');

        $this->get('/manager/orders')
            ->assertStatus(200)
            ->assertSee('Web Programming with PHP and MySQL')
            ->assertSee('130.00');
    }
}
