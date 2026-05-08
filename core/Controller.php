<?php
class Controller {
    public function view($view, $data = []) {
        extract($data);
        require_once "views/header.php";
        require_once "views/" . $view . ".php";
        // Pastikan footer.php ada di folder views sesuai struktur
        require_once "views/footer.php"; 
    }

    public function model($model) {
        require_once "models/" . $model . ".php";
        return new $model;
    }
}