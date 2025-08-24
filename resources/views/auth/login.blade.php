<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Shoe</title>
  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: #f4f4f5;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .form-box {
      background: #fff;
      padding: 40px;
      border-radius: 16px;
      width: 360px;
      text-align: center;
      box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    }

    h2 {
      margin-bottom: 25px;
      color: #111827;
      font-size: 24px;
    }

    input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1.5px solid #d1d5db;
      border-radius: 12px;
      font-size: 14px;
      transition: 0.3s;
    }

    input:focus {
      border-color: #3b82f6;
      outline: none;
    }

    .input-error {
      border-color: #dc2626;
    }

    .error-message {
      color: #dc2626;
      font-size: 13px;
      text-align: left;
      margin-bottom: 5px;
    }

    button {
      width: 100%;
      padding: 12px;
      margin-top: 15px;
      border: none;
      border-radius: 25px;
      font-size: 16px;
      color: white;
      background: #3b82f6;
      cursor: pointer;
    }

    button:hover {
      background: #2563eb;
    }

    p {
      margin-top: 18px;
      font-size: 14px;
      color: #6b7280;
    }

    a {
      color: #3b82f6;
      text-decoration: none;
      font-weight: 500;
    }

    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="form-box">
    <h2>Login</h2>

    <form method="POST" action="{{ route('login') }}">
      @csrf

      <!-- Email -->
      <input 
        type="email" 
        name="email" 
        placeholder="Email" 
        value="{{ old('email') }}" 
        required 
        class="{{ $errors->has('email') ? 'input-error' : '' }}">
      @error('email')
        <div class="error-message">{{ $message }}</div>
      @enderror

      <!-- Password -->
      <input 
        type="password" 
        name="password" 
        placeholder="Password" 
        required 
        class="{{ $errors->has('password') ? 'input-error' : '' }}">
      @error('password')
        <div class="error-message">{{ $message }}</div>
      @enderror

      <button type="submit">Masuk</button>
    </form>

    <p>Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
    <p>
  <a href="{{ route('forgot-pasword') }}">Lupa password?</a>
</p>

  </div>
</body>
</html>
