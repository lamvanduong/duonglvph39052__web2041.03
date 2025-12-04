<?php

class CommentController {

    public $modelComment;
     public $modelProduct;
     public $modelCat;
    

    public function __construct(){
        $this -> modelComment = new CommentModel();
          $this -> modelProduct = new ProductModel();
            $this -> modelCat = new CategoryModel();
    }
      public function home() {
        $title = 'Đây là trang Ql bình luận';
        require_once PATH_VIEW_ADMIN . 'main.php';
    }
    public function usercomment(){
        $view = 'comment/index';
          $title = 'Danh sách ql luận';
            $data = $this->modelComment->getAll();
            // var_dump($data);
            require_once PATH_VIEW_MAIN_ADMIN;
    }

   public function delete(){
    try {
        if (!isset($_GET['id'])) {
            throw new Exception("Thiếu tham số id");
        }

        $id = $_GET['id'];
        $datalistcomment = $this->modelComment->find($id);

        // SAI: if(empty($datalist))
        if (empty($datalistcomment)) {
            throw new Exception("Comment không tồn tại id = $id");
        }

        $this->modelComment->delete($id);

    } catch (\Throwable $th) {
        throw new Exception("Thao tác xóa lỗi: " . $th->getMessage());
    }

    header('Location: ' . BASE_URL_ADMIN . '&action=list-comment');
    exit();
}

public function show(){

}
public function edit() {
    $view = 'comment/edit';
    $title = 'Sửa bình luận';

    // Lấy ID bình luận từ GET
    $id = $_GET['id'] ?? null;
    if (!$id) {
        throw new Exception("Thiếu ID bình luận");
    }

    // Lấy bình luận
    $bl = $this->modelComment->find($id);
    if (!$bl) {
        throw new Exception("Bình luận không tồn tại");
    }

    // Lấy sản phẩm và danh mục liên quan nếu cần
    $product = $this->modelProduct->find($bl['product_id']);
   
    require_once PATH_VIEW_MAIN_ADMIN;
}


public function create(){
  
}

public function store(){
  
}

public function reply(){

}

public function update() {
    try {
        if (!isset($_POST['id'])) {
            throw new Exception("Thiếu ID bình luận");
        }

        $id = $_POST['id'];
        $status = $_POST['status'];

        $this->modelComment->updateStatus($id, $status);

        // Chuyển hướng về danh sách bình luận
        header("Location: " . BASE_URL_ADMIN . "&action=list-comment");
        exit();

    } catch (\Throwable $th) {
        throw new Exception("Lỗi cập nhật bình luận: " . $th->getMessage());
    }
}


}