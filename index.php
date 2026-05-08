<?php
require_once "core/Controller.php";
require_once "controllers/ProductController.php";

$app = new ProductController();
$app->index();