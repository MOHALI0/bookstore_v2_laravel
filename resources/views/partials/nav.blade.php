{{--
====================================================================
315 COMP - Web Programming | Mini Project 2: Online Bookstore
College of Engineering & Computer Science - Jazan University
====================================================================
Blade Partial: Role-Aware Navigation Bar (resources/views/partials/nav.blade.php)
====================================================================
--}}
<header class="site-header">
    <div class="nav-container">
        <!-- Brand -->
        <a href="{{ route('books.index') }}" class="site-brand">
            <span>📚 Online Bookstore</span>
        </a>

        <!-- Navigation Links -->
        <nav>
            <ul class="nav-menu">
                <li>
                    <a href="{{ route('books.index') }}" class="nav-link {{ request()->routeIs('books.index') ? 'active' : '' }}">
                        🏠 Catalog
                    </a>
                </li>

                @auth
                    @if(auth()->user()->isCustomer())
                        <li>
                            <a href="{{ route('orders.mine') }}" class="nav-link {{ request()->routeIs('orders.mine', 'orders.success') ? 'active' : '' }}">
                                📦 My Orders
                            </a>
                        </li>
                    @endif

                    @if(auth()->user()->isManager())
                        <li>
                            <a href="{{ route('books.manage') }}" class="nav-link {{ request()->routeIs('books.manage', 'books.edit') ? 'active' : '' }}">
                                📚 Manage Books
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('books.create') }}" class="nav-link {{ request()->routeIs('books.create') ? 'active' : '' }}">
                                ➕ Add Book
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('manager.users') }}" class="nav-link {{ request()->routeIs('manager.users') ? 'active' : '' }}">
                                👥 View Users
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('manager.orders') }}" class="nav-link {{ request()->routeIs('manager.orders') ? 'active' : '' }}">
                                📋 Customer Orders
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>
        </nav>

        <!-- Auth Session Box -->
        <div class="nav-auth-box">
            @auth
                <span class="user-badge {{ auth()->user()->isManager() ? 'role-manager' : 'role-user' }}">
                    👤 {{ auth()->user()->name }}
                    <strong>({{ ucfirst(auth()->user()->role) }})</strong>
                </span>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm" title="Log out of your account">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}">
                    🔑 Login
                </a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">
                    Register
                </a>
            @endauth
        </div>
    </div>
</header>
