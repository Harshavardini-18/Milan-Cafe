<!DOCTYPE html>
<html>
<head>
  <title>Admin - Reviews | Milan Cafe</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <style>
    body {
      background: linear-gradient(to right, #ffe4e1, #fff0f5);
      font-family: 'Segoe UI', sans-serif;
      padding-top: 40px;
    }

    .container {
      background: #ffffff;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      max-width: 1000px;
    }

    h2 {
      color: #d63384;
      font-weight: 700;
      margin-bottom: 30px;
    }

    .btn-info {
      background-color: #17a2b8;
      border-color: #17a2b8;
    }

    .btn-danger {
      background-color: #d63384;
      border-color: #d63384;
    }

    .btn-danger:hover {
      background-color: #b71c5b;
      border-color: #b71c5b;
    }

    .table {
      border: 1px solid #f4c2c2;
      background-color: #fff;
    }

    .table th {
      background-color: #fff0f5;
      color: #d63384;
      text-align: center;
    }

    .table td {
      vertical-align: middle;
      text-align: center;
    }

    .table tbody tr:hover {
      background-color: #fff8fc;
    }

    .text-end {
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2 class="text-center">🌟 Customer Feedback & Reviews</h2>

    <div class="text-end mb-3">
      <a href="<?php echo base_url('admin/bookings'); ?>" class="btn btn-info me-2">📅 View Bookings</a>
      <a href="<?php echo base_url('admin/logout'); ?>" class="btn btn-danger">🚪 Logout</a>
    </div>

    <table class="table table-bordered table-hover">
      <thead>
        <tr>
          <th>👤 Name</th>
          <th>⭐ Rating</th>
          <th>💬 Comment</th>
          <th>📆 Date</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($reviews as $r): ?>
        <tr>
          <td><?php echo $r->name; ?></td>
          <td><?php echo $r->rating; ?> ★</td>
          <td><?php echo $r->comment; ?></td>
          
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
