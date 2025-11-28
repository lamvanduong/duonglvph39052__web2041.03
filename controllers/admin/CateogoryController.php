<?php

class CateogoryController {

    public $modelCategory;
     public $modelProduct;

    public function __construct(){
        $this->modelCategory = new CategoryModel();
                   $this->modelProduct = new ProductModel();


    }

    public function categoryhome(){
          $title = 'Đây là trang quản trị danh mục';
        require_once PATH_VIEW_ADMIN . 'main.php';
    }

    public function categorylist(){
         $view = 'category/index';
            $title = 'Danh sách danh mục';
            $data = $this->modelCategory->getAll();
            // var_dump($data);
            require_once PATH_VIEW_MAIN_ADMIN;
    }


        public function delete(){
            try {
                if(!isset($_GET['id'])){
                                throw new Exception("Thiếu tham số id");

                }
                $id = $_GET['id'];
                $datalistcategory = $this->modelCategory->find($id);
                if(empty($datalistcategory)){
                                throw new Exception("Category không tồn tại id = $id");

                }
                $this->modelCategory->delete($id);
            } catch (\Throwable $th) {
                        throw new Exception("Thao tác xóa lỗi: " . $th->getMessage());

            }
                header('Location: ' . BASE_URL_ADMIN . '&action=list-category'); 
    exit();
}


    public function show(){

}
public function edit(){
  
}
public function update(){
  
}
public function create(){
    $view = 'category/create';
    $title = 'Tạo mới danh mục';
    $categories = $this->modelCategory->getAll();
    require_once PATH_VIEW_MAIN_ADMIN;
}


public function store(){
    try{
        if (empty($_POST['name'])) {
            throw new Exception("Tên danh mục không được để trống");
        }

        $data = [
            'name' => $_POST['name'],
            'description' => $_POST['description'],
            'category_id' => $_POST['category_id'],
        ];

        $this->modelCategory->insert($data);

        header("Location: " . BASE_URL_ADMIN . "&action=list-category");
        exit();

    } catch (\Throwable $th) {
        throw new Exception("Lỗi thêm mới danh mục: " . $th->getMessage());
    }
}



}