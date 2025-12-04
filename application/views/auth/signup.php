<div class="row">
  <div class="col-md-6 offset-md-3">
    <h3>Sign Up</h3>
    <form id="signupForm" method="post" action="<?= site_url('auth/signup') ?>">
      <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Confirm Password</label>
        <input type="password" name="confirm_password" class="form-control" required>
      </div>
      <button class="btn btn-primary" id="signupBtn">Register</button>
    </form>
    <div id="signupResult" class="mt-3"></div>
  </div>
</div>
<script>
// AJAX submit handled in assets/js/main.js
</script>
