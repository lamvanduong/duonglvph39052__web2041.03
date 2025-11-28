<?php

class UserController {
    public $modelUser;

    public function __construct(){
        $this->modelUser= new UserModel();
    }
    public function home() {
        $title = 'Đây là trang người dùng';
        require_once PATH_VIEW_ADMIN . 'main.php';
    }
  public function userlist(){
         $view = 'user/index';
            $title = 'Danh sách người dùng';
            $data = $this->modelUser->getAll();
            var_dump($data);
            require_once PATH_VIEW_MAIN_ADMIN;
    }

      public function delete(){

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