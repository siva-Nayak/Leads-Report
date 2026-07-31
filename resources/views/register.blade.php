<x-layouts.app title="Create New User" auth="true">
    <div class="auth-card">
        <h1>Create New User</h1>
        <div class="muted">Assign email, password, role, and active status.</div>

        @if($errors->any())
            <div class="alert error" style="margin-top: 14px;">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}">
            @csrf
            <label>Name
                <input type="text" name="name" value="{{ old('name') }}" required>
            </label>
            <label>Email ID
                <input type="email" name="email" value="{{ old('email') }}" required>
            </label>
            <label>Password
                <input type="password" name="password" required>
            </label>
            <label>Confirm Password
                <input type="password" name="password_confirmation" required>
            </label>
            <label>User Role
                <select name="role" required>
                    <option value="Admin">Admin</option>
                    <option value="Executive">Executive</option>
                </select>
            </label>
            <div class="actions">
                <button type="submit">Create User</button>
                <a class="button ghost" href="{{ route('login') }}">Back to Login</a>
            </div>
        </form>
    </div>
</x-layouts.app>
