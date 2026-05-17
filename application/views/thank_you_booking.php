<!DOCTYPE html>
<html>
<head>
  <title>Thank You - Booking | Milan Cafe</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #ffe4e6, #fff0f5);
      height: 100vh;
      margin: 0;
      font-family: 'Lora', 'serif';
      display: flex;
      justify-content: center;
      align-items: center;
      animation: fadeIn 1.2s ease-in-out;
    }

    .thank-you-box {
      background: #ffffff;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      max-width: 500px;
      text-align: center;
    }

    h2 {
      color: #28a745;
      font-weight: 600;
      margin-bottom: 15px;
    }

    .lead {
      color: #6c757d;
      font-size: 1.1rem;
    }

    .btn-primary {
      background-color: #d63384;
      border-color: #d63384;
    }

    .btn-primary:hover {
      background-color: #c2185b;
      border-color: #c2185b;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: scale(0.95); }
      to { opacity: 1; transform: scale(1); }
    }
  </style>
</head>
<body>
  <div class="thank-you-box">
    <h2>🎉 Thank You for Your Reservation!</h2>
    <p class="lead">We’re absolutely delighted to welcome you to <strong>Milan Cafe</strong>! 💖</p>
    <p class="lead">Your table is reserved and our team can’t wait to serve you with warmth and flavor. ☕🍰</p>
    <p class="lead">See you soon! Until then, stay cozy and caffeinated. 😊</p>
    <a href="<?php echo base_url(); ?>" class="btn btn-primary mt-4">🏠 Back to Home</a>
  </div>
</body>
</html>
