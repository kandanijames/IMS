<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Change Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="height:100vh;">
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card p-4 shadow">
        <h3 class="mb-3 text-center">Change Password</h3>

        <!-- Success message -->
        <?php if($this->session->flashdata('success')): ?>
          <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
          <div class="text-center mt-3">
            <a href="<?= site_url('auth/login') ?>" class="btn btn-primary">Proceed to Login</a>
          </div>
        <?php endif; ?>

        <!-- Error message -->
        <?php if($this->session->flashdata('error')): ?>
          <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <!-- Form only shows if no success message -->
        <?php if(!$this->session->flashdata('success')): ?>
          <form method="post" action="<?= site_url('auth/change_password') ?>">
            <div class="mb-3">
              <label>New Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
              <label>Confirm Password</label>
              <input type="password" name="password_confirm" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success w-100">Update Password</button>
          </form>
        <?php endif; ?>

        <div class="text-center mt-3">
          <a href="<?= site_url('auth/login') ?>">Back to Login</a>
        </div>

      </div>
    </div>
  </div>
</div>
</body>
</html>
