<div class="login-wrapper" style="max-width:400px;margin:60px auto;">
    <h2>Login</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul style="margin:0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf

        <div class="form-group">
            <label for="email">Email address</label>
            <input type="email" name="email" id="email" class="form-control"
                   value="{{ old('email') }}" required autofocus>
        </div>

        <div class="form-group" style="margin-top:15px;">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>

        <div class="form-group" style="margin-top:10px;">
            <label>
                <input type="checkbox" name="remember"> Remember me
            </label>
        </div>

        <button type="submit" class="btn btn-primary" style="margin-top:15px;">
            Log In
        </button>
    </form>
</div>
