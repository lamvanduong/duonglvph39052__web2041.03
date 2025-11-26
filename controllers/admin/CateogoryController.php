<?php

class CateogoryController {

    public $modelCategory;

    public function __construct(){
        $this->modelCategory = new CategoryModel();

    }

    public function categoryhome(){
          $title = 'Đây là trang quản trị danh mục';
        require_once PATH_VIEW_ADMIN . 'main.php';
    }

    public function categorylist(){
         $view = 'category/index';
            $title = 'Danh sách danh mục';
            $data = $this->modelCategory->getAll();
            var_dump($data);
            require_once PATH_VIEW_MAIN_ADMIN;
    }
}