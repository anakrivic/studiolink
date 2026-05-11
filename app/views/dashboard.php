<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1>Welcome to StudioLink Dashboard</h1>

    <p>You are successfully logged in.</p>

    <a href="?page=logout" class="btn btn-danger">
        Logout
    </a>

    <?php if ($_SESSION['role'] == 'admin') { ?>

        <a href="?page=add-studio" class="btn btn-dark">
            Add Studio
        </a>

    <?php } ?>

    <a href="?page=studios" class="btn btn-primary">
        View Studios
    </a>
<a href="?page=reservations" class="btn btn-success">
    My Reservations
</a>
</div>

</body>
</html>