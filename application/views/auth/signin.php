<div class="row">
  <div class="col-md-6 offset-md-3">
    <h3>Sign In</h3>
    <form id="signinForm" method="post" action="<?= site_url('auth/signin') ?>">
      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>
      <div class="form-group">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <button class="btn btn-primary" id="signinBtn">Sign In</button>
    </form>
    <div id="signinResult" class="mt-3"></div>
  </div>
</div>
