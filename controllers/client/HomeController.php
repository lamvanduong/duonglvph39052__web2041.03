<?php

class HomeController
{

     private $productModel;
     public function __construct()
     {
        $this->productModel = new ProductModel();
     }
    public function index() 
    {
        $view = 'home';
        $top4Lastest = $this->productModel->top4Lastest();
         $top4view = $this->productModel->top4viecount();
        require_once PATH_VIEW_MAIN_CLIENT;
    }
    public function clinethome(){
      
        if (!isset($_SESSION['user_id'])) {
            header("Location: " . BASE_URL . "?action=login");
            exit();
        }

        $view = 'home-clinet-login';
        $top4Lastest = $this->productModel->top4Lastest();
        $top4view = $this->productModel->top4viecount();
        require_once PATH_VIEW_MAIN_CLIENT;
    }


}