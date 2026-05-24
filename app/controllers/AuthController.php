<?php

require_once "app/models/User.php";

class AuthController {

    public static function login($conn) {

        if(isset($_POST['login'])) {

            $email = $_POST['email'];
            $password = $_POST['password'];

            $result = User::login($conn, $email, $password);

            if(mysqli_num_rows($result) > 0) {

                $user = mysqli_fetch_assoc($result);

                $_SESSION['role'] = $user['role'];
                $_SESSION['user'] = $email;

                header("Location: ?page=dashboard");
                exit();

            }
        }
    }

    public static function register($conn) {

        if(isset($_POST['register'])) {

            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            User::register($conn, $username, $email, $password);

            header("Location: ?page=login");
            exit();
        }
    }

    public static function logout() {

        if(isset($_GET['page']) && $_GET['page'] == 'logout') {

            session_destroy();

            header("Location: ?page=login");
            exit();
        }
    }
}