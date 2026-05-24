<?php
session_start();


require_once "config/database.php";
require_once "app/models/User.php";
require_once "app/models/Studio.php";
require_once "app/controllers/StudioController.php";
require_once "app/controllers/AuthController.php";

StudioController::addStudio($conn);
StudioController::deleteStudio($conn);
AuthController::login($conn);
AuthController::register($conn);
AuthController::logout();

$message = "";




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