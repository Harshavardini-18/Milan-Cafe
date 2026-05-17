<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - View Bookings</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📋 All Table Bookings</h2>
        <a href="<?php echo base_url('index.php/admin/logout'); ?>" class="btn btn-outline-danger">Logout</a>
    </div>

    <?php if (!empty($bookings)): ?>
    
    <table class="table table-bordered table-hover bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Guests</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php $i = 1; foreach ($bookings as $booking): ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo $booking->name; ?></td>
                <td><?php echo $booking->email; ?></td>
                <td><?php echo $booking->phone_number; ?></td>
                <td><?php echo $booking->guests; ?></td>
                <td><?php echo $booking->booking_date; ?></td>
                <td>
                    <a href="<?php echo base_url('index.php/admin/edit/'.$booking->id); ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="<?php echo base_url('index.php/admin/delete/'.$booking->id); ?>" 
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Are you sure you want to delete?');">
                       Delete
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php else: ?>
        <div class="alert alert-info text-center">No bookings found.</div>
    <?php endif; ?>

</div>

</body>
</html>