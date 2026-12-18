@php
    // Panel register aktif jika membuka /register atau register gagal validasi
    $showRegister = request()->routeIs('register') || $errors->register->any();
@endphp
<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $showRegister ? 'Register' : 'Login' }} · UniShare</title>
    @vite(['resources/css/auth.css', 'resources/js/auth.js'])
  </head>
  <body>
    <div class="container {{ $showRegister ? 'right-panel-active' : '' }}" id="container">

      {{-- ========== REGISTER ========== --}}
      <div class="form-container register-container">
        <form method="POST" action="{{ route('register.store') }}">
          @csrf
          <h1>Register</h1>

          <input type="text" name="name" placeholder="Name"
                 value="{{ $errors->register->any() ? old('name') : '' }}" required />
          @error('name', 'register') <small class="error-text">{{ $message }}</small> @enderror

          <input type="email" name="email" placeholder="Email"
                 value="{{ $errors->register->any() ? old('email') : '' }}" required />
          @error('email', 'register') <small class="error-text">{{ $message }}</small> @enderror

          <input type="password" name="password" placeholder="Password" required />
          @error('password', 'register') <small class="error-text">{{ $message }}</small> @enderror

          <input type="password" name="password_confirmation" placeholder="Confirm Password" required />

          <button type="submit">Get Started</button>
        </form>
      </div>

      {{-- ========== LOGIN ========== --}}
      <div class="form-container login-container">
        <form method="POST" action="{{ route('login.store') }}">
          @csrf
          <h1>Login</h1>

          @if (session('status'))
            <small class="status-text">{{ session('status') }}</small>
          @endif

          <input type="email" name="email" placeholder="Email"
                 value="{{ $errors->register->any() ? '' : old('email') }}" required />
          @error('email', 'login') <small class="error-text">{{ $message }}</small> @enderror

          <input type="password" name="password" placeholder="Password" required />
          @error('password', 'login') <small class="error-text">{{ $message }}</small> @enderror

          <div class="content">
            <label class="remember">
              <input type="checkbox" name="remember" /> Remember me
            </label>
            <div class="pass-link">
              <a href="{{ route('password.request') }}">Forgot Password?</a>
            </div>
          </div>

          <button type="submit">Login</button>
        </form>
      </div>

      {{-- ========== OVERLAY (tidak berubah) ========== --}}
      <div class="overlay-container">
        <div class="overlay">
          <div class="overlay-panel overlay-left">
            <h1 class="title">UniShare</h1>
            <p>Share skills. Share things. Build your campus community.</p>
            <h2 class="title">Hello friend</h2>
            <p>If you already have an account you can login here. Welcome back and have fun</p>
            <button type="button" class="ghost" id="login">Login</button>
          </div>

          <div class="overlay-panel overlay-right">
            <h1 class="title">UniShare</h1>
            <p>Share skills. Share things. Build your campus community.</p>
            <h2 class="title">Start your <br /> journey</h2>
            <p>If don't have an account yet, you can register first and start your journey</p>
            <button type="button" class="ghost" id="register">Register</button>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>