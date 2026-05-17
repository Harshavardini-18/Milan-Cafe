<!DOCTYPE html>
<html>
<head>
  <title>Admin Register - Milan Cafe</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    body {
      background: linear-gradient(to right, #ffe4e6, #fff0f5);
      height: 100vh;
      font-family: 'Segoe UI', sans-serif;
    }

    .register-card {
      width: 100%;
      max-width: 400px;
      padding: 30px;
      border-radius: 20px;
      background-color: #ffffff;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
      animation: fadeIn 1s ease-in-out;
    }

    h4 {
      color: #d63384;
      font-weight: 600;
    }

    .btn-success {
      background-color: #d63384;
      border-color: #d63384;
    }

    .btn-success:hover {
      background-color: #c2185b;
      border-color: #c2185b;
    }

    .form-control:focus {
      border-color: #d63384;
      box-shadow: 0 0 0 0.2rem rgba(214, 51, 132, 0.25);
    }

    .login-link a {
      color: #d63384;
      text-decoration: none;
    }

    .login-link a:hover {
      text-decoration: underline;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body class="d-flex justify-content-center align-items-center">
  <div class="register-card text-center">
    <h4 class="mb-3">☕ Admin Sign Up 🍰</h4>

    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger"><?php echo $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <form action="<?php echo base_url('admin/do_register'); ?>" method="POST">
      <input type="text" name="username" class="form-control mb-3" placeholder="👤 Username" required>
      <input type="password" name="password" class="form-control mb-3" placeholder="🔒 Password" required>
      <button type="submit" class="btn btn-success w-100">🎉 Create Admin</button>
    </form>

    <p class="mt-3 login-link">
      Already have an account? <a href="<?php echo base_url('admin/login'); ?>">🔑 Login</a>
    </p>
  </div>
</body>
</html>
