<x-layouts.app title="User Management">
    <section class="card">
        <h2>New User Create</h2>
        <form class="grid-form" method="POST" action="{{ route('users.store') }}">
            @csrf
            <label>Name
                <input name="name" value="{{ old('name') }}" required>
            </label>
            <label>Email ID
                <input type="email" name="email" value="{{ old('email') }}" required>
            </label>
            <label>Password
                <input type="password" name="password" required>
            </label>
            <label>User Role
                <select name="role" required>
                    <option value="Admin">Admin</option>
                    <option value="Executive">Executive</option>
                </select>
            </label>
            <label>Status
                <select name="is_active" required>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </label>
            <button type="submit">Create User</button>
        </form>
    </section>

    <section class="card" style="margin-top: 16px;">
        <h2>Users</h2>
        <table>
            <thead>
                <tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Action</th></tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->role }}</td>
                        <td>
                            <span class="badge {{ $user->is_active ? 'ok' : 'danger' }}">
                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('users.status', $user) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="is_active" value="{{ $user->is_active ? 0 : 1 }}">
                                <button class="ghost" type="submit">{{ $user->is_active ? 'Deactivate' : 'Activate' }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-layouts.app>
