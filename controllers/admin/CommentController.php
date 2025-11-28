<?php

class CommentController {

    public $modelComment;

    public function __construct(){
        $this -> modelComment = new CommentModel();
    }
      public function home() {
        $title = 'Đây là trang Ql bình luận';
        require_once PATH_VIEW_ADMIN . 'main.php';
    }
    public function usercomment(){
        $view = 'comment/index';
          $title = 'Danh sách ql luận';
            $data = $this->modelComment->getAll();
            var_dump($data);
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
public function edit(){
  
}
public function update(){
  
}
public function create(){
  
}

public function store(){
  
}


}