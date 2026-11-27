@extends('layouts.main')

@section('title', 'Registered Users')

@section('content')
    <div class="catalog-header-bar">
        <div>
            <h2>👥 Registered System Users</h2>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.2rem;">
                List of all registered customer and staff accounts stored in the database.
            </p>
        </div>
        <div style="font-size: 0.9rem; color: var(--text-muted);">
            Total Accounts: <strong>{{ $users->count() }}</strong>
            ({{ $managerCount }} Managers, {{ $customerCount }} Customers)
        </div>
    </div>

    <div class="table-card">
        @if($users->isEmpty())
            <div class="empty-state">
                <h3>No users found</h3>
                <p>No user records are present in the database.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th style="width: 70px;">User ID</th>
                            <th>Full Name</th>
                            <th>Email Address</th>
                            <th style="width: 140px; text-align: center;">Role</th>
                            <th style="width: 190px;">Registered Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $u)
                            <tr>
                                <td>#{{ $u->id }}</td>
                                <td><strong>{{ $u->name }}</strong></td>
                                <td>{{ $u->email }}</td>
                                <td style="text-align: center;">
                                    <span class="user-badge {{ $u->isManager() ? 'role-manager' : 'role-user' }}">
                                        {{ ucfirst($u->role) }}
                                    </span>
                                </td>
                                <td style="color: var(--text-muted); font-size: 0.88rem;">
                                    {{ $u->created_at?->format('M j, Y, g:i a') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
