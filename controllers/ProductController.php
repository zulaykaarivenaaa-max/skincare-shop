<?php
class ProductController extends Controller {
    public function index() {
        $productModel = $this->model("Product");
        $data["products"] = $productModel->getProducts();
        $this->view("home", $data);
    }
}