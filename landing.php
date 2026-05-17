<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Milan Cafe</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600&display=swap" rel="stylesheet" />
  <style>
    * {
      font-family: 'Lora', serif;
    }
    .hero {
      background-image: url('<?php echo base_url("assets/images/cafe.jpg"); ?>');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      height: 90vh;
      color: whitesmoke;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding-left: 60px;
      box-shadow: inset 0 0 0 1000px rgba(0, 0, 0, 0.4);
    }
    .menu-card {
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .menu-card:hover {
      transform: scale(1.03);
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
    }
    .section {
      background-color: #f8f9fa;
      padding: 40px 20px;
      margin-top: 40px;
      border-radius: 10px;
    }
    .gallery img {
      height: 250px;
      object-fit: cover;
    }
    .form-control {
      margin-bottom: 15px;
    }
    .text-danger {
      font-weight: bold;
    }
  </style>
</head>

<body>

<header class="bg-dark text-light py-3 px-4 d-flex justify-content-between align-items-center">
  <h1 class="h4 m-0">☕🍞 Milan Cafe</h1>
  <nav>
    <a href="#" class="text-light text-decoration-none mx-2 fw-bold">Home</a>
    <a href="#" class="text-light text-decoration-none mx-2 fw-bold">About</a>
    <a href="#" class="text-light text-decoration-none mx-2 fw-bold">Menu</a>
    <a href="#" class="text-light text-decoration-none mx-2 fw-bold">Gallery</a>
    <a href="#" class="text-light text-decoration-none mx-2 fw-bold">Book Table</a>
  </nav>
</header>

<section class="hero">
  <h2 class="display-4 fw-bold">Welcome to Milan Cafe</h2>
  <p class="fs-4">Experience a Good Taste of Foods and Delicious Items</p>
</section>

<section class="container my-5">
  <h2 class="text-center mb-3">About Us</h2>
  <p class="text-center mb-4">Experience the taste that our Cafe gives....!!! 😊</p>
  <div class="row align-items-center">
    <div class="col-md-6">
      <h3 class="fw-bold">Growth</h3>
      <p>Milan Café is a cozy and inviting place that offers a delightful blend of food, coffee, and comfort.</p>
      <div class="d-flex gap-4 mt-3">
        <div class="text-center">
          <span class="text-warning h4">20+</span><br>
          <small>Years Experience</small>
        </div>
        <div class="text-center">
          <span class="text-warning h4">10</span><br>
          <small>Menu Items</small>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <img src="<?php echo base_url('assets/images/bg.jpg'); ?>" class="img-fluid rounded shadow" alt="About Image" />
    </div>
  </div>
</section>

<section class="container py-5 section">
  <h2 class="text-center mb-2">Menu</h2>
  <p class="text-center text-muted mb-5">Enlighten the Joy of Taste and the Food</p>
  <div class="row g-4">
    <?php
    $menu_items = [
      'ESPRESSO' => 'Pure and concentrated coffee shot with crema on top.',
      'AMERICANO' => 'Espresso diluted with hot water. Milder and smooth.',
      'LATTE' => 'Espresso with steamed milk. Creamy and smooth.',
      'CAPPUCCINO' => 'Equal espresso, milk, and foam. Frothy and strong.',
      'MOCHA' => 'Espresso blended with chocolate. Sweet and rich.',
      'MACCHIATO' => 'Espresso "stained" with a splash of milk.'
    ];
    foreach ($menu_items as $name => $desc): ?>
      <div class="col-md-4">
        <div class="card menu-card p-4 h-100">
          <h5 class="text-danger"><?php echo $name; ?></h5>
          <p><?php echo $desc; ?></p>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="container section">
  <h2 class="text-center text-dark">Gallery</h2>
  <p class="text-center text-muted">Best Varieties of Dishes are Available</p>
  <div class="row g-3 gallery">
    <?php
    $images = ['coffee1.jpg', 'coffee2.jpg', 'coffee3.jpg', 'coffee4.jpg', 'coffee5.jpg', 'coffee6.jpg'];
    foreach ($images as $img): ?>
      <div class="col-md-4">
        <img src="<?php echo base_url('assets/images/' . $img); ?>" class="img-fluid rounded shadow" alt="<?php echo $img; ?>">
      </div>
    <?php endforeach; ?>
  </div>
</section>

<section class="container my-5 section">
  <h2 class="text-center">Book Table</h2>
  <p class="text-center">Fill the Details Properly</p>
  <form class="row justify-content-center" method="POST" action="#">
    <div class="col-md-6 mb-3"><input type="text" class="form-control" placeholder="Name" required /></div>
    <div class="col-md-6 mb-3"><input type="email" class="form-control" placeholder="Email" required /></div>
    <div class="col-md-6 mb-3"><input type="tel" class="form-control" placeholder="Phone Number" required /></div>
    <div class="col-md-6 mb-3"><input type="number" class="form-control" placeholder="Number of Guests" required /></div>
    <div class="col-md-6 mb-3"><input type="date" class="form-control" required /></div>
    <div class="text-center">
      <button type="submit" class="btn btn-primary">Book Table</button>
    </div>
  </form>
</section>

<footer class="container section text-center">
  <div class="row">
    <div class="col-md-6 mb-4">
      <h5 class="text-danger">Contact Info</h5>
      <p>📍 Alamathi Road, Avadi-87</p>
      <p>📞 +91-7358020151</p>
      <p>📧 milancafe@gmail.com</p>
    </div>
    <div class="col-md-6">
      <h5 class="text-danger">Opening Hours</h5>
      <p>Weekdays: 10:00 AM - 10:00 PM</p>
      <p>Weekends: 10:00 AM - 11:00 PM</p>
    </div>
  </div>
</footer>

</body>
</html>
