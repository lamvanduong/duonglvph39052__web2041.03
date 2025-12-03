<?php
// có class chứa các function thực thi xử lý logic 
class ProductController
{
    public $modelProduct;
       public $modelCat;

       public  $UserModel;

       public $usercomment;

    public function __construct()
        {
            $this->modelProduct = new ProductModel();
            $this->modelCat = new CategoryModel();
            $this->UserModel = new UserModel();
            $this->usercomment = new CommentModel();
            
            
        }

   

        // thống kê

 public function home() {
      
        $view = 'dashboard/dashboard';
        $datadasboad = $this->modelProduct->getAll();
          $datadasboaduser = $this->UserModel->getAll();
            $datadasboad = $this->modelProduct->getAll();
            $datadasboadusercomment = $this->usercomment->getAll();
        require_once PATH_VIEW_ADMIN . 'main.php';
    }


    
    
    public function index(){
            $view = 'product/index';
            $title = 'Danh sách sản phẩm';
            $data = $this->modelProduct->getAll();
            // var_dump($data);
            require_once PATH_VIEW_MAIN_ADMIN;
    }

    // xóa 

   public function delete(){
    try {
        if(!isset($_GET['id'])){   
            throw new Exception("Thiếu tham số id");
        }

        $id = $_GET['id'];
        $datalist = $this->modelProduct->find($id);

        if(empty($datalist)){
            throw new Exception("Product không tồn tại id = $id");
        }

      
        $this->modelProduct->delete($id);

    } catch (\Throwable $th) {
   
        throw new Exception("Thao tác xóa lỗi: " . $th->getMessage());
    }

    header('Location: ' . BASE_URL_ADMIN . '&action=list-product'); 
    exit();
}


    public function create() {
      
        $view = 'product/create';
        $title = 'Tạo mới sản phẩm';
       
        $categories = $this->modelCat->getAll();
        require_once PATH_VIEW_MAIN_ADMIN;
    }

    
    public function store(){
        try {
            $data = $_POST +$_FILES;
            if($data["image"]["size"]>0){
                $data["image"]=upload_file('products',$data["image"]);
            }else
            {
                 $data["image"] = null;
            }
             $this->modelProduct->insert($data);

        } catch (\Throwable $th) {
            throw new Exception("Thao tác tạo mới lỗi");
        }
          header('Location:' .BASE_URL_ADMIN .'&action=create-product');
        exit();
    }
  
    // xem chi tiết sản phẩm

    public function show(){
       $view = 'product/show';
        $title = 'Tạo mới sản phẩm';
        
    }

    // Sửa

    public function edit(){
          $view = 'product/edit';
        $title = 'Sửa sản phẩm';
        
        // kiểm id xem hợp lệ không
        if(isset($_POST["id"])){
             throw new Exception("Thiếu ID sản phẩm");
        }
        $id = $_GET["id"];
        $product = $this->modelProduct->find($id);
         $categories = $this->modelCat->getAll();

       if (empty($product)) {
        throw new Exception("Sản phẩm không tồn tại");
    }

    
       require_once PATH_VIEW_MAIN_ADMIN;
    }

   
   public function update()
{
    try {

        $id = $_POST["id"];   

        $data = [
            'category_id' => $_POST['category_id'],
            'name'        => $_POST['name'],
            'description' => $_POST['description'],
            'price'       => $_POST['price'],
            'quantily'    => $_POST['quantily'],
           
            'image'       => null,
        ];

      
        $existing = $this->modelProduct->find($id);

      
        if (isset($_FILES['image']) && !empty($_FILES['image']['name']) && $_FILES['image']['size'] > 0) {
        
            $uploaded = upload_file('products', $_FILES['image']);
            $data['image'] = $uploaded;
        } else {
         
            $data['image'] = $existing['image'] ?? null;
        }

        $this->modelProduct->update($id, $data);

        // chuyển hướng
        header("Location: " . BASE_URL_ADMIN . "&action=list-product");
        exit();

    } catch (\Throwable $th) {
        throw new Exception("Lỗi cập nhật sản phẩm: " . $th->getMessage());
    }
}

   



}
