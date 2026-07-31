<x-layouts.app title="Login" auth="true">
    <div class="auth-panel">
        <div class="app-heading">
            <div class="app-logo">CV</div>
            <div class="app-title">Consumer Voice</div>
            <div class="app-subtitle">Complaint & Review Management System</div>
        </div>

        <div class="auth-card">
            <div class="auth-intro">
                <h1>Login</h1>
                <div class="muted">Enter your email ID and password to continue.</div>
            </div>

            @if($errors->any())
                <div class="alert error" style="margin-top: 14px;">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf
                <label>Email ID
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus>
                </label>
                <label>Password
                    <input type="password" name="password" required>
                </label>
                <div class="actions">
                    <button type="submit">Login</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
