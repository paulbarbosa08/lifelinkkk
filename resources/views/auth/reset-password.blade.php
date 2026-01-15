<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reset Password | LifeLink</title>
  <link rel="stylesheet" href="{{ asset('frontend/css/ResetPassword.css') }}">
</head>

<body>

  <div class="image-wrapper">
    <img src="{{ asset('frontend/images/RESET PASSWORD.png') }}" alt="Background">
  </div>

  <div class="reset-card">
    <div class="logo-container">
      <img src="{{ asset('frontend/images/LOGO02.png') }}" alt="LifeLink Logo" class="box-logo">
    </div>

    <h1 class="title">Reset Password</h1>
    <p class="description">Your new password must be different from previous used passwords.</p>

    @if ($errors->any())
      <div style="color:red; margin-bottom:10px;">
        @foreach ($errors->all() as $error)
          <div>{{ $error }}</div>
        @endforeach
      </div>
    @endif

    <form action="{{ route('password.update') }}" method="POST">
      @csrf

      <input type="hidden" name="token" value="{{ $token }}">
      <input type="hidden" name="email" value="{{ $email }}">

      <div class="input-group">
        <label for="password" class="input-label">Password</label>
        <input type="password" id="password" name="password" class="password-input" placeholder="Enter new password" required>
      </div>

      <div class="input-group">
        <label for="password_confirmation" class="input-label">Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="password-input" placeholder="Confirm new password" required>
      </div>

      <div class="divider"></div>

      <button type="submit" class="submit-button">Submit</button>
    </form>
  </div>

</body>
</html>
