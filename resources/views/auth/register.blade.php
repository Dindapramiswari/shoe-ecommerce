<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register - Shoe Game</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #f2f2f2;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }

    .form-container {
      background: #fff;
      padding: 30px 40px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      width: 350px;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #333;
    }

    input {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
    }

    input:focus {
      border-color: #007bff;
      outline: none;
    }

    .input-error {
      border-color: #dc2626;
    }

    .error-message {
      color: #dc2626;
      font-size: 13px;
      margin-bottom: 8px;
    }

    button {
      width: 100%;
      padding: 12px;
      background: #007bff;
      border: none;
      border-radius: 6px;
      color: #fff;
      font-size: 16px;
      cursor: pointer;
      margin-top: 10px;
    }

    button:hover {
      background: #0056b3;
    }

    p {
      text-align: center;
      font-size: 14px;
      margin-top: 12px;
    }

    a {
      color: #007bff;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Register</h2>
    <form method="POST" action="{{ route('register') }}">
      @csrf

      <!-- Name -->
      <input type="text" name="name" placeholder="Nama" required value="{{ old('name') }}">
      @error('name')
        <div class="error-message">{{ $message }}</div>
      @enderror

      <!-- Email -->
      <input type="email" name="email" placeholder="Email" required value="{{ old('email') }}">
      @error('email')
        <div class="error-message">{{ $message }}</div>
      @enderror

      <!-- Password -->
      <input type="password" name="password" placeholder="Password" required>
      @error('password')
        <div class="error-message">{{ $message }}</div>
      @enderror

      <!-- Confirm Password -->
      <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
      
      <button type="submit">Daftar</button>
    </form>

    <p>Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
  </div>
</body>
</html>
