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
                // user -> redirect to logged-in home
                header("Location: " . BASE_URL . "?action=home-clinet-login");
            }
            exit();

        } catch (\Throwable $e) {
            $error = $e->getMessage();
            $this->loginform($error);
        }
    }

    //  đăng ký tài khoản

    public function registerform($error = ''){
        $view = 'register/register';
        $title = 'Tạo tài khoản';
        require_once PATH_VIEW_MAIN_CLIENT;
    }
    public function registerFormaccount() {
        try {
            if (empty($_POST['username']) || empty($_POST['email']) || empty($_POST['password']) || empty($_POST['confirm_password'])) {
                throw new Exception("Tất cả trường không được để trống");
            }

            $username = trim($_POST['username']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];

            if ($password !== $confirm_password) {
                throw new Exception("Mật khẩu không trùng khớp");
            }

            if (strlen($password) < 6) {
                throw new Exception("Mật khẩu phải có ít nhất 6 ký tự");
            }

            $existingUser = $this->modellogin->findByUsername($username);
            if ($existingUser) {
                throw new Exception("Tên đăng nhập đã tồn tại");
            }

            $existingEmail = $this->modellogin->findByIdentifier($email);
            if ($existingEmail) {
                throw new Exception("Email đã được đăng ký");
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            
            $data = [
                'username' => $username,
                'email' => $email,
                'password' => $hashedPassword
            ];

            if ($this->modellogin->insert($data)) {
                header("Location: " . BASE_URL . "?action=login&success=1");
                exit();
            } else {
                throw new Exception("Lỗi đăng ký tài khoản, vui lòng thử lại");
            }

        } catch (\Throwable $e) {
            $error = $e->getMessage();
            $this->registerform($error);
        }
    }

    /**
     * login tài khoản
     */
    public function logout(){
        session_destroy();
        header("Location: " . BASE_URL);
        exit();
    }
}