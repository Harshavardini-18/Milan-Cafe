<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Milan Cafe</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <!-- Bootstrap & Google Fonts -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;600&display=swap" rel="stylesheet">
  <link rel="icon" type="image/x-icon" href="assets/bg.jpg">

  <style>
    * {
      font-family: 'Lora', serif;
    }

    body {
      background-color: #fffdf7;
      color: #333;
    }

    .hero {
      background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url("<?php echo base_url('assets/cafe.jpg'); ?>") center/cover no-repeat;
      height: 90vh;
      display: flex;
      align-items: center;
      padding: 0 60px;
      color: #fff;
    }

    .hero h2, .hero p {
      text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
    }

    nav a:hover {
      color: #ffc107 !important;
    }

    .menu-card {
      border: none;
      border-radius: 16px;
      background: linear-gradient(to bottom right, #fff1e6, #fff);
      padding: 20px;
      transition: all 0.3s ease-in-out;
    }

    .menu-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 12px 24px rgba(0, 0, 0, 0.1);
    }

    .section {
      background-color: #fff9f3;
      padding: 60px 20px;
      border-radius: 15px;
      margin-bottom: 40px;
    }

    .gallery img {
      height: 250px;
      object-fit: cover;
      border-radius: 15px;
      transition: transform 0.3s;
    }

    .gallery img:hover {
      transform: scale(1.04);
    }

    .btn-primary {
      background: linear-gradient(to right, #f78ca0, #f9748f);
      border: none;
      padding: 10px 25px;
      border-radius: 25px;
      font-weight: bold;
    }

    .btn-primary:hover {
      background: linear-gradient(to right, #f9748f, #f78ca0);
    }

    .form-control {
      border-radius: 10px;
      border: 1px solid #fcdede;
      margin-bottom: 15px;
    }

    footer {
      background-color: #f8f9fa;
      padding: 40px 0;
    }
  </style>
</head>
<body>

<!-- Header -->
<header class="bg-dark text-light py-3 px-4 d-flex justify-content-between align-items-center">
  <h1 class="h4 m-0">☕🍞<span class="text-warning">Milan Cafe</span></h1>
  <nav>
    <a href="#hero" class="text-light mx-2 text-decoration-none fw-bold">Home</a>
    <a href="#about" class="text-light mx-2 text-decoration-none fw-bold">About</a>
    <a href="#menu" class="text-light mx-2 text-decoration-none fw-bold">Menu</a>
    <a href="#gallery" class="text-light mx-2 text-decoration-none fw-bold">Gallery</a>
    <a href="#book-table" class="text-light mx-2 text-decoration-none fw-bold">Book</a>
  </nav>
</header>

<!-- Hero Section -->
<section class="hero" id="hero">
  <div>
    <h2 class="display-4 fw-bold">☕🥞Welcome to Milan Cafe</h2>
    <p class="lead">Step into a world where rich flavors, cozy ambience, and heartfelt hospitality await you.🍃</p>
    <p>Your perfect cup of comfort is just a sip away.🌸</p>
  </div>
</section>

<!-- About Section -->
<section class="container section" id="about">
  <h2 class="text-center text-danger mb-3">About Milan Cafe</h2>
  <p class="text-center text-muted mb-5">Not just a cafe, but a heartfelt experience💗 — where every cup connects, every dish delights, and every visit feels like home.☘️</p>
  <div class="row align-items-center">
    <div class="col-md-6">
      <img src="<?php echo base_url('assets/bg.jpg'); ?>" class="img-fluid rounded shadow" alt="Cafe">
    </div>
    <div class="col-md-6">
      <h4 class="fw-bold text-primary">Serving Love, One Cup at a Time Since 2003</h4>
      <p>Milan Cafe is a beloved family-run establishment located in the heart of Avadi. With over two decades of service, we have become a cozy retreat for students, professionals, and families alike. Our passion lies in crafting delicious moments with freshly brewed coffee and soul-satisfying food.</p>
      <p>Our space blends vintage charm with contemporary elegance — offering the perfect environment to read, relax, work, or share conversations over a cup of warmth. At Milan Cafe, every dish is a story, and every cup is served with care.</p>
      <ul class="list-unstyled mt-3">
        <li>✅ Fresh, locally sourced ingredients for every meal</li>
        <li>✅ Warm, welcoming staff that treats you like family</li>
        <li>✅ Vegan, vegetarian & gluten-free options always available</li>
        <li>✅ Free Wi-Fi, calm corners, and a peaceful vibe</li>
      </ul>
    </div>
  </div>
</section>

<!-- Menu Section -->
<section class="container section" id="menu">
  <h2 class="text-center text-danger">Our Signature Menu</h2>
  <p class="text-center text-muted mb-4">Curated with care, crafted with flavor — indulge in our most cherished selections, designed to awaken your senses and brighten your day.</p>
  <div class="row g-4">
    <?php
    $items = ['ESPRESSO', 'AMERICANO', 'LATTE', 'CAPPUCCINO', 'MOCHA', 'MACCHIATO'];
    $descriptions = [
      'A bold and concentrated shot of coffee, topped with a rich layer of golden crema – pure energy in a cup.',
      'Smooth and balanced, this espresso-based drink offers a milder taste and a longer sip of satisfaction.',
      'Espresso blended with creamy steamed milk – a perfect harmony of strength and smoothness.',
      'A classic favorite with a rich espresso base, velvety milk, and a thick layer of foam – delightful and uplifting.',
      'A decadent blend of espresso and chocolate, offering sweet warmth in every delicious sip.',
      'Espresso “kissed” with a dash of foamed milk – subtle, aromatic, and satisfyingly rich.'
    ];
    foreach ($items as $i => $name): ?>
    <div class="col-md-4">
      <div class="menu-card h-100">
        <h5 class="text-danger"><?php echo $name; ?></h5>
        <p><?php echo $descriptions[$i]; ?></p>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Gallery Section -->
<section class="container section" id="gallery">
  <h2 class="text-center text-danger">Memories at Milan</h2>
  <p class="text-center text-muted mb-4">A glimpse into our vibrant world of flavors, smiles, and unforgettable moments. Welcome to where joy meets taste.</p>
  <div class="row g-3 gallery">
    <?php
    $gallery = ['coffee1.jpg', 'coffee2.jpg', 'coffee3.jpg', 'coffee5.jpg', 'coffee6.jpg', 'coffeee4.jpg'];
    foreach ($gallery as $img): ?>
    <div class="col-md-4">
      <img src="<?php echo base_url('assets/' . $img); ?>" class="img-fluid shadow-sm" alt="Gallery image">
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Book Table -->
<section class="container section" id="book-table">
  <h2 class="text-center text-danger">Reserve Your Table</h2>
  <p class="text-center mb-4">Planning a catch-up, celebration, or a quiet coffee moment? Fill in your details and let us take care of the rest — your cozy corner awaits!</p>

  <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success text-center"><?php echo $this->session->flashdata('success'); ?></div>
  <?php elseif ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger text-center"><?php echo $this->session->flashdata('error'); ?></div>
  <?php endif; ?>

  <form class="row justify-content-center" method="POST" action="<?php echo base_url('booking/submit'); ?>">
    <div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Your Name" required></div>
    <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Your Email" required></div>
    <div class="col-md-6"><input type="tel" name="phone_number" class="form-control" placeholder="Phone Number" required></div>
    <div class="col-md-6"><input type="number" name="guests" class="form-control" placeholder="Guests" required></div>
    <div class="col-md-6"><input type="date" name="booking_date" class="form-control" required></div>
    <div class="text-center mt-3">
      <button type="submit" class="btn btn-primary">Book Table</button>
    </div>
  </form>
</section>

<!-- Review Section -->
<section class="container section">
  <h4 class="text-center text-danger mb-4">We’d Love to Hear From You</h4>
  <p class="text-center mb-3">Every guest is a part of our story. Share your thoughts, moments, and memories — your feedback helps us grow and serve you better.</p>
  <form action="<?php echo base_url('review/submit'); ?>" method="POST" class="row justify-content-center">
    <div class="col-md-6">
      <input type="text" name="name" class="form-control" placeholder="Your Name" required>
      <select name="rating" class="form-control" required>
        <option value="">Rate Your Experience</option>
        <option value="5">★★★★★ - Absolutely Loved It</option>
        <option value="4">★★★★☆ - Very Pleasant</option>
        <option value="3">★★★☆☆ - It Was Okay</option>
        <option value="2">★★☆☆☆ - Needs Some Work</option>
        <option value="1">★☆☆☆☆ - Could Be Better</option>
      </select>
      <textarea name="comment" class="form-control" rows="3" placeholder="Write your review here..." required></textarea>
      <div class="text-center mt-3">
        <button type="submit" class="btn btn-primary">Submit Review</button>
      </div>
    </div>
  </form>
</section>

<!-- Footer -->
<footer class="text-center section">
  <div class="row">
    <div class="col-md-6 mb-4">
      <h5 class="text-danger">📍 Get in Touch</h5>
      <p>Visit us at Alamathi Road, Avadi-87</p>
      <p>📞 Call us: +91-7358020151</p>
      <p>📧 Email: milancafe@gmail.com</p>
    </div>
    <div class="col-md-6">
      <h5 class="text-danger">🕒 We’re Open</h5>
      <p>Weekdays: 10:00 AM – 10:00 PM</p>
      <p>Weekends: 10:00 AM – 11:00 PM</p>
      <p>Walk in anytime — we’re always brewing happiness!</p>
    </div>
  </div>
</footer>

</body>
</html>
