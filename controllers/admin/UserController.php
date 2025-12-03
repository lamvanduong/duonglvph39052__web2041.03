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
            // var_dump($data);
            require_once PATH_VIEW_MAIN_ADMIN;
    }
public function delete(){
    try {
        if(!isset($_GET['id'])){
            throw new Exception('Thiếu tham số ID');
        }

        $id = $_GET['id'];

        // Lấy dữ liệu user theo ID
        $datalistuserlist = $this->modelUser->find($id);

        if(empty($datalistuserlist)){
            throw new Exception("User không tồn tại id = $id");
        }

       
        if (isset($datalistuserlist['is_name']) && $datalistuserlist['is_name'] == 1) {
            throw new Exception("User này không thể xóa vì is_name = 1");
        }

        // Xóa
        $this->modelUser->delete($id);

    } catch (\Throwable $th) {
        throw new Exception("Thao tác xóa lỗi: " . $th->getMessage());
    }

    header('Location: ' . BASE_URL_ADMIN . '&action=list-user');
    exit();
}



    public function show(){

}
public function edit(){
    $view = 'user/edit';
    $title = 'Sửa user';

    if(!isset($_GET["id"]) || empty($_GET["id"])){
        throw new Exception("Thiếu ID user");
    }

    $id = $_GET["id"];

    // Lấy dữ liệu user hiện tại
    $usere = $this->modelUser->find($id);

    if(empty($usere)){
        throw new Exception("User không tồn tại");
    }

    // Tạo danh sách lựa chọn is_main
    $is_main_options = [
        ['is_main' => 0],
        ['is_main' => 1]
    ];
     $status_main = [
        ['status' => 0],
        ['status' => 1]
    ];

    require_once PATH_VIEW_MAIN_ADMIN;
}


public function update() {
    try {
        if (!isset($_POST['id']) || empty($_POST['id'])) {
            throw new Exception("Thiếu ID user");
        }

        $id = $_POST['id'];

        // Nếu password để trống (không muốn đổi), bạn có thể giữ password cũ:
        if (empty($_POST['password'])) {
            // Lấy password hiện tại từ DB
            $user = $this->modelUser->find($id);
            $hashedPassword = $user['password'];
        } else {
            $hashedPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);
        }

        $data = [
            'username' => $_POST['username'],
            'password' => $hashedPassword,
            'email'    => $_POST['email'],
            'is_main'  => isset($_POST['is_main']) ? $_POST['is_main'] : 0,
             'status'  => isset($_POST['status']) ? $_POST['status'] : 0,
        ];

        $this->modelUser->update($id, $data);

        header("Location: " . BASE_URL_ADMIN . "&action=list-user");
        exit();
    } catch (\Throwable $th) {
        // Hiện thông báo lỗi rõ ràng
        echo "Lỗi update user: " . $th->getMessage();
    }
}


}