<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Sistema Biblioteka</title>

  <link href="<?= base_url('templates/matrix-admin/dist/css/style.min.css'); ?>" rel="stylesheet" />
</head>
<body class="bg-light">

<div class="container">
  <div class="row justify-content-center" style="margin-top: 80px;">
    <div class="col-md-5">
      <div class="card">
        <div class="card-body">
          <h4 class="card-title mb-3">Login</h4>

          <?php if (session()->getFlashdata('pesan')) : ?>
            <div class="alert alert-warning">
              <?= session()->getFlashdata('pesan'); ?>
            </div>
          <?php endif; ?>

          <form action="<?= base_url('login'); ?>" method="post">
            <?= csrf_field(); ?>

            <div class="mb-3">
              <label class="form-label">Username</label>
              <input type="text" name="username" class="form-control" value="<?= old('username'); ?>" required>
            </div>

            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>

            <button class="btn btn-primary w-100" type="submit">Login</button>

            <div class="text-muted mt-3" style="font-size: 12px;">
              Default demo: <b>admin / admin123</b>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

<script src="<?= base_url('templates/matrix-admin/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js'); ?>"></script>
</body>
</html>