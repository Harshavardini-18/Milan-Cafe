<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Booking Successful - Milan Cafe</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
    }
    .success-container {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
    }
    .card {
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<div class="container success-container">
  <div class="card bg-white">
    <h2 class="text-success mb-3">✅ Booking Successful!</h2>
    <p class="lead">Thank you for booking a table at <strong>Milan Cafe</strong>.</p>
    <p>We look forward to serving you.</p>
    <a href="<?php echo base_url(); ?>" class="btn btn-primary mt-3">🏠 Back to Home</a>
  </div>
</div>

</body>
</html>
