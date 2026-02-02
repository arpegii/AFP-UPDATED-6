<h2>Forgot Password</h2>

@if (session('status'))
    <div style="color: green">{{ session('status') }}</div>
@endif

@if ($errors->any())
    <div style="color: red">{{ $errors->first() }}</div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf
    <input type="email" name="email" placeholder="Enter your email" required>
    <button type="submit">Send Reset Link</button>
</form>

<p><a href="{{ route('auth.form') }}">Back to Login</a></p>
