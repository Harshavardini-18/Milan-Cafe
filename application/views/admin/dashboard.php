<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
  <div class="container mt-4">
    <h2 class="text-center text-danger">Admin Dashboard</h2>
    <div class="text-end">
      <a href="<?php echo base_url('admin/logout'); ?>" class="btn btn-sm btn-danger">Logout</a>
    </div>

    <h4 class="mt-4 text-primary">📅 Bookings</h4>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Name</th><th>Email</th><th>Phone</th><th>Guests</th><th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($bookings as $b): ?>
        <tr>
          <td><?php echo $b->name; ?></td>
          <td><?php echo $b->email; ?></td>
          <td><?php echo $b->phone_number; ?></td>
          <td><?php echo $b->guests; ?></td>
          <td><?php echo $b->booking_date; ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <h4 class="mt-5 text-primary">🌟 Customer Reviews</h4>
    <table class="table table-bordered">
      <thead>
        <tr>
          <th>Name</th><th>Rating</th><th>Comment</th><th>Date</th>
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
