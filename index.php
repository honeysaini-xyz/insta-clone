<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Instagram</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background: #fafafa; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
    .wrapper { display: flex; flex-direction: column; align-items: center; }
    .card { background: #fff; border: 1px solid #dbdbdb; border-radius: 4px; padding: 40px 40px 20px; width: 350px; }
    .logo { text-align: center; margin-bottom: 28px; font-size: 42px; font-weight: bold; font-style: italic; color: #262626; }
    input { width: 100%; background: #fafafa; border: 1px solid #dbdbdb; border-radius: 3px; padding: 10px 12px; font-size: 12px; margin-bottom: 8px; outline: none; }
    input:focus { border-color: #a8a8a8; }
    .btn-login { width: 100%; background: #0095f6; color: #fff; border: none; border-radius: 8px; padding: 10px; font-size: 14px; font-weight: 600; cursor: pointer; margin-top: 4px; margin-bottom: 12px; }
    .divider { display: flex; align-items: center; gap: 12px; margin: 12px 0; }
    .divider span { flex: 1; height: 1px; background: #dbdbdb; }
    .divider p { font-size: 13px; font-weight: 600; color: #8e8e8e; }
    .fb-btn { width: 100%; background: none; border: none; color: #385185; font-size: 14px; font-weight: 600; cursor: pointer; margin-bottom: 16px; }
    .forgot { display: block; text-align: center; font-size: 12px; color: #385185; text-decoration: none; margin-top: 4px; }
    .signup-card { background: #fff; border: 1px solid #dbdbdb; border-radius: 4px; padding: 20px; width: 350px; margin-top: 12px; text-align: center; font-size: 14px; }
    .signup-card a { color: #0095f6; font-weight: 600; text-decoration: none; }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="card">
      <div class="logo">Instagram</div>

      <form action="register.php" method="POST">
        <input type="text" name="username" placeholder="Username" />
        <input type="text" name="email" placeholder="Email" />
        <input type="password" name="password" placeholder="Password" />
        <button type="submit" class="btn-login">Sign up</button>
      </form>

      <div class="divider"><span></span><p>OR</p><span></span></div>
      <button class="fb-btn">Log in with Facebook</button>
      <a href="#" class="forgot">Forgot password?</a>
    </div>
    <div class="signup-card">
      Already have an account? <a href="#">Log in</a>
    </div>
  </div>
</body>
</html>
