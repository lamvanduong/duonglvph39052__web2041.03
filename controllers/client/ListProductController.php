<?php

class ListProductController {

    private $proModel ;
    private $catModel;

    public function __construct()
    {
                $this->proModel = new ProductModel();
                   $this->catModel = new CategoryModel();
    }

    public function viewpro(){
        $view = 'product_list';
        $title = 'Danh sách sản phẩm';
     
       
        $categoryId = $_GET['category_id'] ?? '';
        if (!empty($categoryId)) {
            $data = $this->proModel->getByCategory($categoryId);
        } else {
            $data = $this->proModel->getAll();
        }

        $datacate = $this->catModel->getAll();

        if (isset($_GET['ajax']) && $_GET['ajax'] == 1) {
            require_once PATH_VIEW_CLIENT . 'partials/product_cards.php';
            return;
        }

        require_once PATH_VIEW_MAIN_CLIENT;

    }
}