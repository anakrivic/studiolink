<?php
session_start();


require_once "config/database.php";

$message = "";

if (isset($_POST['register'])) {

    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users (username, email, password, role)
            VALUES ('$username', '$email', '$password', 'user')";

    mysqli_query($conn, $sql);

    $message = "Uspešna registracija!";
}


if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users
            WHERE email='$email'
            AND password='$password'";

    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

    $user = mysqli_fetch_assoc($result);

$_SESSION['role'] = $user['role'];
        $_SESSION['user'] = $email;

        header("Location: ?page=dashboard");
        exit;

    } else {

        $message = "Pogrešan email ili password!";
    }
}

if (isset($_POST['addStudio'])) {

    $title = $_POST['title'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $image = $_POST['image'];

    $sql = "INSERT INTO studios (title, description, price, image)
            VALUES ('$title', '$description', '$price', '$image')";

    mysqli_query($conn, $sql);

    $message = "Studio dodat!";
}

if (isset($_POST['reserveStudio'])) {

    $user_email = $_SESSION['user'];
    $studio_title = $_POST['studio_title'];
    $reservation_date = date("Y-m-d");
    $reservation_time = $_POST['reservation_time'];
    $phone = $_POST['phone'];

    $sql = "INSERT INTO reservations
        (user_email, studio_title, reservation_date,
         reservation_time, phone)

        VALUES

        ('$user_email', '$studio_title', '$reservation_date',
         '$reservation_time', '$phone')";

    mysqli_query($conn, $sql);

    $message = "Studio reserved!";
}

if (isset($_POST['deleteStudio'])) {

    $studio_id = $_POST['studio_id'];

    $sql = "DELETE FROM studios
            WHERE id='$studio_id'";

    mysqli_query($conn, $sql);

    $message = "Studio deleted!";
}

if (isset($_GET['page']) && $_GET['page'] == 'logout') {

    session_destroy();

    header("Location: ?page=login");
    exit;
}

$page = $_GET['page'] ?? 'login';

if ($page == 'register') {

    include "app/views/register.php";

} elseif ($page == 'dashboard') {

    include "app/views/dashboard.php";

} elseif ($page == 'add-studio') {

    include "app/views/add-studio.php";

} elseif ($page == 'studios') {

    include "app/views/studios.php";

} elseif ($page == 'reservations') {

    include "app/views/reservations.php";
} else {

    include "app/views/login.php";
}

?>