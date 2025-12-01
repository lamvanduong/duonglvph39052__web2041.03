<?php

class AuthController {
    public $modellogin;

    public function __construct()
    {
        $this->modellogin = new AuthModel();
    }


        public function home() {
        // $title = '';
        require_once PATH_VIEW_MAIN_CLIENT . 'main.php';
    }


    public function loginform($error = ''){
        $view = 'login/Auth';
        $title = 'Đăng nhập tài khoản';
       
        require_once PATH_VIEW_MAIN_CLIENT;
    }
    public function loginFormaccount(){
        try {
            if(empty($_POST['email']) || empty($_POST['password'])){
                throw new Exception("Email và Password không được để trống");
            }
            $email = trim($_POST['email']);
            $password = $_POST['password'];

            $user = $this->modellogin->findByIdentifier($email);

              if(!$user){
                throw new Exception("User không tồn tại");
            }



             if(!password_verify($password, $user['password'])){
                throw new Exception("Sai mật khẩu");
            }

            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['is_main'] = $user['is_main'];
            if($user['is_main'] == 1){
                // admin
                header("Location: " . BASE_URL_ADMIN . "&action=list-user");
            } else {
                header("Location: " . BASE_URL);
            }
            exit();

        } catch (\Throwable $e) {
            $error = $e->getMessage();
            $this->loginform($error);
        }
    }
}