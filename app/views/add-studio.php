<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Studio</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">Add Studio</h2>
<?php if (!empty($message)) { ?>

<div class="alert alert-success">
    <?php echo $message; ?>
</div>

<?php } ?>
    <form method="POST">

        <div class="mb-3">
            <input type="text" name="title" class="form-control" placeholder="Studio title">
        </div>

        <div class="mb-3">
            <textarea name="description" class="form-control" placeholder="Description"></textarea>
        </div>

        <div class="mb-3">
            <input type="number" name="price" class="form-control" placeholder="Price">
        </div>

        <div class="mb-3">
            <input type="text" name="image" class="form-control" placeholder="Image URL">
        </div>

        <button type="submit" name="addStudio" class="btn btn-dark">
            Add Studio
        </button>
<a href="?page=studios" class="btn btn-primary">
    View Studios
</a>
    </form>

</div>

</body>
</html>