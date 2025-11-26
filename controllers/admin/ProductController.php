<?php
// có class chứa các function thực thi xử lý logic 
class ProductController
{
    public $modelProduct;

    public function __construct()
        {
            $this->modelProduct = new ProductModel();
        }

    public function home() {
        $title = 'Đây là trang ql sản phẩm';
        require_once PATH_VIEW_ADMIN . 'main.php';
    }
    
    
    public function index(){
            $view = 'product/index';
            $title = 'Danh sách sản phẩm';
            $data = $this->modelProduct->getAll();
            var_dump($data);
            require_once PATH_VIEW_MAIN_ADMIN;
    }

    
}
