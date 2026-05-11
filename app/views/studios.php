<?php
require_once "config/database.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Studios</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1 class="mb-4">Studios</h1>
<?php if (!empty($message)) { ?>

<div class="alert alert-success">
    <?php echo $message; ?>
</div>

<?php } ?>
    <a href="?page=dashboard" class="btn btn-secondary mb-4">
        Back to Dashboard
    </a>

    <a href="?page=logout" class="btn btn-danger mb-4">
        Logout
    </a>

    <div class="row">

        <?php

        $sql = "SELECT * FROM studios";
        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($result)) {

        ?>

        <div class="col-md-4 mb-4">

            <div class="card h-100">

                <img src="<?php echo $row['image']; ?>" class="card-img-top">

                <div class="card-body">

                    <h5><?php echo $row['title']; ?></h5>

                    <p><?php echo $row['description']; ?></p>

                    <p><strong>$<?php echo $row['price']; ?>/hour</strong></p>

                    <form method="POST">

                    <input type="text"
                           name="phone"
                           class="form-control mb-2"
                           placeholder="Phone number">

                    <input type="text"
                            name="reservation_time"
                            class="form-control mb-2"
                            placeholder="Reservation time (e.g. 14:00)">

                        <input type="hidden"
                               name="studio_title"
                               value="<?php echo $row['title']; ?>">

                        <button type="submit"
                                name="reserveStudio"
                                class="btn btn-dark">

                            Reserve

                        </button>

                    </form>

<?php if ($_SESSION['role'] == 'admin') { ?>

<form method="POST" class="mt-2">

    <input type="hidden"
           name="studio_id"
           value="<?php echo $row['id']; ?>">

    <button type="submit"
            name="deleteStudio"
            class="btn btn-danger">

        Delete

    </button>

</form>

<?php } ?>

                </div>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

</body>
</html>