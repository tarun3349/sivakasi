<div class="card" style="max-width:460px;margin:24px auto;padding:24px;">
  <h2 style="margin-top:0">Create an account</h2>
  <form method="post">
    <label>Email</label>
    <input class="input" type="email" name="email" required placeholder="you@example.com" />
    <div style="height:10px"></div>
    <label>Mobile number</label>
    <input class="input" type="tel" name="mobile" required placeholder="10-digit mobile" pattern="[0-9]{10}" />
    <div style="height:10px"></div>
    <label>Password</label>
    <input class="input" type="password" name="password" required minlength="6" placeholder="••••••••" />
    <div style="height:16px"></div>
    <button class="button primary" type="submit">Register</button>
    <a class="button" href="/public/login.php" style="margin-left:8px;">Login</a>
  </form>
</div>
