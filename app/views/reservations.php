<?php
require_once "config/database.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Reservations</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1 class="mb-4">My Reservations</h1>

    <a href="?page=dashboard" class="btn btn-secondary mb-4">
        Back to Dashboard
    </a>

    <a href="?page=logout" class="btn btn-danger mb-4">
        Logout
    </a>

    <table class="table table-bordered">

        <tr>
            <th>Studio</th>
            <th>Date</th>
            <th>Time</th>
            <th>Phone</th>
        </tr>

        <?php

        $user = $_SESSION['user'];

        $sql = "SELECT * FROM reservations
                WHERE user_email='$user'";

        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($result)) {

        ?>

        <tr>

            <td><?php echo $row['studio_title']; ?></td>

            <td><?php echo $row['reservation_date']; ?></td>

            <td><?php echo $row['reservation_time']; ?></td>

            <td><?php echo $row['phone']; ?></td>

        </tr>

        <?php } ?>

    </table>

</div>

</body>
</html>