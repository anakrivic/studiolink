<?php

class Studio {

    public static function getAll($conn) {

        $sql = "SELECT * FROM studios";

        return mysqli_query($conn, $sql);
    }

    public static function add($conn, $title, $description, $price, $image) {

        $sql = "INSERT INTO studios
                (title, description, price, image)

                VALUES

                ('$title', '$description', '$price', '$image')";

        return mysqli_query($conn, $sql);
    }

    public static function delete($conn, $id) {

        $sql = "DELETE FROM studios
                WHERE id='$id'";

        return mysqli_query($conn, $sql);
    }
}