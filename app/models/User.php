<?php

class User {

    public static function login($conn, $email, $password) {

        $sql = "SELECT * FROM users
                WHERE email='$email'
                AND password='$password'";

        return mysqli_query($conn, $sql);
    }

    public static function register($conn, $username, $email, $password) {

        $sql = "INSERT INTO users
                (username, email, password, role)

                VALUES

                ('$username', '$email', '$password', 'user')";

        return mysqli_query($conn, $sql);
    }
}