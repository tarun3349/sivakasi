<h2 style="margin-top:0">Admin Profile</h2>
<div class="card" style="padding:16px; max-width:520px; margin-bottom:16px;">
  <h3 style="margin-top:0">Profile Info</h3>
  <form method="post" style="display:grid; grid-template-columns: 1fr 1fr auto; gap:8px; align-items:end;">
    <input type="hidden" name="update_profile" value="1" />
    <div>
      <label>Email</label>
      <input class="input" type="email" name="email" required value="<?= e(current_user()['email']) ?>" />
    </div>
    <div>
      <label>Mobile</label>
      <input class="input" type="tel" name="mobile" required value="<?= e(current_user()['mobile']) ?>" />
    </div>
    <button class="button" type="submit">Save</button>
  </form>
</div>

<div class="card" style="padding:16px; max-width:520px;">
  <h3 style="margin-top:0">Change Password</h3>
  <form method="post" style="display:flex; gap:8px;">
    <input type="hidden" name="change_password" value="1" />
    <input class="input" type="password" name="password" required placeholder="New password" />
    <button class="button primary" type="submit">Update</button>
  </form>
  <p style="color:var(--text-muted); margin-top:8px;">Default admin email: <?= e(DEFAULT_ADMIN_EMAIL) ?></p>
</div>
