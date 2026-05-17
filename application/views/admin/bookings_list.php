<!DOCTYPE html>
<html>
<head>
    <title>📋 All Bookings - Milan Cafe Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }
        .table thead th {
            background-color: #343a40;
            color: white;
        }
        .actions .btn {
            margin-right: 4px;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
    </style>
</head>
<body class="p-5">

<div class="container">
    <div class="topbar">
        <h2>📋 All Table Bookings</h2>
        <a href="<?= base_url('admin/logout') ?>" class="btn btn-outline-danger">Logout</a>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
    <?php elseif ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
    <?php endif; ?>

    <table class="table table-bordered table-striped bg-white">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Guests</th>
                <th>Date</th>
                <th>Created At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($bookings)): ?>
                <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><?= $booking->id ?></td>
                        <td><?= htmlspecialchars($booking->name) ?></td>
                        <td><?= htmlspecialchars($booking->email) ?></td>
                        <td><?= htmlspecialchars($booking->phone_number) ?></td>
                        <td><?= $booking->guests ?></td>
                        <td><?= $booking->booking_date ?></td>
                        <
                        <td class="actions">
                            <a href="<?= base_url('admin/edit_booking/' . $booking->id) ?>" class="btn btn-sm btn-warning">✏️ Edit</a>
                            <a href="<?= base_url('admin/delete_booking/' . $booking->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this booking?');">🗑️ Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="8" class="text-center">No bookings found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
