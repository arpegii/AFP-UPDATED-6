<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password</title>
<style>
body {
    background: linear-gradient(#000, #9a9adf);
    font-family: Arial, sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}
.card {
    background: #fff;
    width: 360px;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,.2);
}
input {
    width: 100%;
    padding: 12px;
    margin: 8px 0;
    border-radius: 25px;
    border: 1px solid #ddd;
    font-size: 14px;
}
.submit {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 25px;
    background: linear-gradient(to right, #004e92, #000428);
    color: #fff;
    font-size: 14px;
    margin-top: 10px;
    cursor: pointer;
}
.submit:hover {
    opacity: 0.9;
}
.error {
    color: red;
    margin-bottom: 10px;
    text-align: center;
    font-size: 12px;
}
.success {
    color: green;
    margin-bottom: 10px;
    text-align: center;
    font-size: 12px;
}
a.back-link {
    color: black;
    font-size: 12px;
    text-decoration: none;
}
a.back-link:hover {
    color: #004e92;
}
h2 {
    text-align: center;
    margin-bottom: 20px;
}
</style>
</head>
<body>

<div class="card">
    <h2>Reset Password</h2>

    {{-- Display errors --}}
    @if ($errors->any())
        <div class="error">{{ $errors->first() }}</div>
    @endif

    {{-- Display success message --}}
    @if (session('status'))
        <div class="success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <input type="email" name="email" value="{{ $email ?? old('email') }}" placeholder="Email" required>
        <input type="password" name="password" placeholder="New Password" required>
        <input type="password" name="password_confirmation" placeholder="Confirm Password" required>

        <button type="submit" class="submit">Reset Password</button>
    </form>

    <p style="text-align:center; margin-top:10px;">
        <a href="{{ route('auth.form') }}" class="back-link">Back to Login</a>
    </p>
</div>

</body>
</html>
