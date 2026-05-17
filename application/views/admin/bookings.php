<!DOCTYPE html>
<html>
<head>
  <title>Admin Bookings - Milan Cafe</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #ffe6f0; /* Light pink background */
      font-family: 'Segoe UI', sans-serif;
      padding: 40px;
    }
    .container {
      background: #ffffff;
      border-radius: 16px;
      padding: 30px 40px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }
    h2 {
      font-weight: bold;
      color: #6a1b9a;
    }
    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
    }
    .btn-logout {
      background-color: #e91e63;
      color: white;
      font-weight: 500;
      padding: 8px 20px;
      border-radius: 8px;
      border: none;
    }
    .btn-logout:hover {
      background-color: #c2185b;
    }
    table th {
      background-color: #ab47bc;
      color: white;
      text-align: center;
      font-size: 15px;
      vertical-align: middle;
    }
    table td {
      text-align: center;
      vertical-align: middle;
      background-color: #fff5fb;
      color: #333;
      font-size: 14px;
    }
    .table-striped tbody tr:nth-child(even) td {
      background-color: #ffeaf5;
    }
    .btn-edit {
      background-color: #ffca28;
      color: #000;
      font-weight: 500;
      border-radius: 6px;
      padding: 5px 10px;
      border: none;
    }
    .btn-edit:hover {
      background-color: #f4b400;
    }
    .btn-delete {
      background-color: #f06292;
      color: #fff;
      font-weight: 500;
      border-radius: 6px;
      padding: 5px 10px;
      border: none;
    }
    .btn-delete:hover {
      background-color: #d81b60;
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="top-bar">
      <h2>📋 All Bookings - Milan Cafe</h2>
      <a href="<?= base_url('admin/logout'); ?>" class="btn btn-logout">Logout</a>
    </div>

    <?php if (empty($bookings)): ?>
      <div class="alert alert-info text-center">No bookings found.</div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Guests</th>
              <th>Date</th>
              <th>Booked At</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($bookings as $i => $row): ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($row->name) ?></td>
                <td><?= htmlspecialchars($row->email) ?></td>
                <td><?= htmlspecialchars($row->phone_number) ?></td>
                <td><?= $row->guests ?></td>
                <td><?= $row->booking_date ?></td>
              
                <td>
                  <a href="<?= base_url('admin/edit/' . $row->id) ?>" class="btn btn-edit btn-sm">Edit</a>
                  <a href="<?= base_url('admin/delete/' . $row->id) ?>" class="btn btn-delete btn-sm" onclick="return confirm('Are you sure to delete this booking?')">Delete</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

</body>
</html>
