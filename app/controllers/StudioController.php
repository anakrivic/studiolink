<?php

require_once "app/models/Studio.php";

class StudioController {

    public static function addStudio($conn) {

        if(isset($_POST['addStudio'])) {

            $title = $_POST['title'];
            $description = $_POST['description'];
            $price = $_POST['price'];
            $image = $_POST['image'];

            Studio::add($conn, $title, $description, $price, $image);

            header("Location: ?page=studios");
            exit();
        }
    }

    public static function deleteStudio($conn) {

        if(isset($_POST['deleteStudio'])) {

            $studio_id = $_POST['studio_id'];

            Studio::delete($conn, $studio_id);

            header("Location: ?page=studios");
            exit();
        }
    }
}