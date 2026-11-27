# Online Bookstore — Role-Based Laravel Edition

**315 COMP – Web Programming | Project 2: Online Bookstore**  
Jazan University, College of Engineering & Computer Science (Academic Year 2026–2027)

---

## Features & Role Access

- **Authentication & Sessions:** Login (`/login`), Customer Registration (`/register`), and Logout (`/logout`) with Bcrypt password hashing and session regeneration.
- **Guest Access:** Browse/search/filter the book catalog (`/`). Protected pages redirect cleanly to `/login`.
- **Customer (`user` role):** Select books with live JavaScript total calculation, check out selected books (`/checkout`), decrement inventory atomically inside a DB transaction, view invoice receipt, and review personal order history (`/my-orders`).
- **Manager (`manager` role):** Protected via `EnsureManager` middleware on `/books/manage`, `/books/create`, `/books/{id}/edit`, `DELETE /books/{id}`, `/manager/users`, and `/manager/orders`.

---

## Seeded Accounts (`DatabaseSeeder`)

| Role | Name | Email | Password |
| :--- | :--- | :--- | :--- |
| Manager | `manager` | `manager@bookstore.com` | `password123` |
| Customer 1 | `user1` | `user1@bookstore.com` | `password123` |
| Customer 2 | `user2` | `user2@bookstore.com` | `password123` |

---

## Quick Local Setup

```bash
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```

Run the automated test suite:

```bash
php artisan test
```
