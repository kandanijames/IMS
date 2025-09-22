<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center" style="height:100vh;">
<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card p-4 shadow">
        <h3 class="mb-3 text-center">Forgot Password</h3>

        <!-- Success message with Back to Login button -->
        <?php if($this->session->flashdata('success')): ?>
          <div class="alert alert-success">
            <?= $this->session->flashdata('success') ?>
          </div>
          <div class="text-center mt-3">
            <a href="<?= site_url('auth/login') ?>" class="btn btn-primary">Back to Login</a>
          </div>
        <?php endif; ?>

        <!-- Error message -->
        <?php if($this->session->flashdata('error')): ?>
          <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <!-- Form only shows if no success flashdata -->
        <?php if(!$this->session->flashdata('success')): ?>
          <form method="post" action="<?= site_url('auth/forgot_password') ?>">
            <div class="mb-3">
              <label>Username</label>
              <input type="text" name="username" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-warning w-100">Reset Password</button>
          </form>
        <?php endif; ?>

        <!-- Optional: link to login for users who want to go back without submitting -->
        <div class="text-center mt-3">
          <a href="<?= site_url('auth/login') ?>">Back to Login</a>
        </div>

      </div>
    </div>
  </div>
</div>
</body>
</html>
