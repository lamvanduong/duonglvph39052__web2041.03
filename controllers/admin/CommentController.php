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
    
}