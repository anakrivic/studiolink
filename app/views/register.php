<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-4">

            <h2 class="mb-4 text-center">Register</h2>
<?php if (!empty($message)) { ?>

<div class="alert alert-info">
    <?php echo $message; ?>
</div>

<?php } ?>
            <form method="POST" action="">

                <div class="mb-3">
                    <input type="text" name="username" class="form-control" placeholder="Username">
                </div>

                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email">
                </div>

                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password">
                </div>

                <button type="submit" name="register" class="btn btn-dark w-100">
                    Register
                </button>

            </form>

        </div>

    </div>

</div>

</body>
</html>

<p class="text-center mt-3">
    Already have an account?
    <a href="?page=login">Login</a>
</p>