@extends('layouts.login')

@section('content')
<div class="login-container">
  <!-- Kiri -->
  <div class="login-left">
    <div class="overlay">
      <div>
        <h1>SELAMAT DATANG DI<br>MONITORING LIMBAH B3!</h1>
        <span class="btn-start">START</span>
      </div>
    </div>
  </div>

  <!-- Kanan -->
  <div class="login-right">
    <div class="login-box">
      <h2>Login</h2>
      <p>Monitoring Limbah B3</p>

      <form method="POST" action="/Masuk">
        @csrf

        <div class="form-group">
          <label for="email">Email / Username</label>
          <input type="email" name="email" id="email" required>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <input type="password" name="password" id="password" required>
        </div>

        <div class="form-check">
          <input type="checkbox" name="remember" id="remember">
          <label for="remember">Ingat saya</label>
        </div>

        <button type="submit" class="btn-login">Login</button>
      </form>
    </div>
  </div>
</div>
@endsection
