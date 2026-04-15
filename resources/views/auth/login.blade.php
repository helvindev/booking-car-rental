<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        /* Styling sederhana */
        body { font-family: Arial, sans-serif; padding: 30px; }
        form { max-width: 300px; margin: auto; }
        input[type="email"], input[type="password"] {
            width: 100%; padding: 8px; margin: 8px 0;
        }
        button {
            padding: 10px; width: 100%; background-color: #007BFF; color: white; border: none;
        }
        .error { color: red; font-size: 0.9em; }
    </style>
</head>
<body>
    <h2>Login</h2>

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Login</button>
    </form>
</body>
</html>
