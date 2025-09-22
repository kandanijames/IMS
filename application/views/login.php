<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?><!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <title>Login Page</title>

    <!-- Bootstrap core CSS -->
	<link href="<?php echo base_url('assets/css/bootstrap.min.css'); ?>" rel="stylesheet">
    <!-- Custom styles for Login -->
    <link href="<?php echo base_url('assets/css/login.css'); ?>" rel="stylesheet">
	
  </head>
  <body>
  <section class="vh-100" style="background-color: #508bfc;">
  <div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-12 col-md-8 col-lg-6 col-xl-5">
        <div class="card shadow-2-strong" style="border-radius: 1rem;">
          <div class="card-body p-5 text-center">

            <h3 class="mb-5">Sign in</h3>

          <form method="post" action="<?php echo site_url('login/authenticate'); ?>">
            <div data-mdb-input-init class="form-outline mb-4">
            	<label class="form-label" for="typeEmailX-2">Email</label>
              <input type="text" id="typeEmailX-2" class="form-control form-control-lg" placeholder="Enter Username" required/>
            </div>

            <div data-mdb-input-init class="form-outline mb-4">
            	<label class="form-label" for="typePasswordX-2">Password</label>
              <input type="password" id="typePasswordX-2" class="form-control form-control-lg" placeholder="Enter Passord" required/>
            </div>

            <?php if (isset($error)) { echo "<p style='color:red;'>$error</p>"; } ?>

            <button data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg btn-block" type="submit">Login</button>
          </form>
            <hr class="my-4">

          </div>
        </div>
      </div>
    </div>
  </div>
</section>
</html>