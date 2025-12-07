<?php

class DetaliProductController {
    private $productModel ;

    public function __construct()
    {
            $this->productModel = new ProductModel();
    }

    public function show(){
      try {

        if(!isset($_GET["id"]))
{
    throw new Exception ("không tồn tại tham số ID");

}
    $id = $_GET["id"];
    // lấy tt
    $pro = $this->productModel->find($id);
    if(empty($pro)){
        throw new Exception ("không tồn tại sản phẩm id = $id");
    }

    $view_count =$pro["view_count"] + 1;
    

    $this->productModel->updateViewCount($view_count,$id);

    
      $commentModel = new CommentModel();
      $comments = $commentModel->getByProductId($id);

      $view = 'detali_product';
      $title = 'chi tiết sản phẩm';
      } catch (Exception $ex) {
        throw new Exception('lỗi thao tác');
      }
        require_once PATH_VIEW_MAIN_CLIENT;
    }


  
   
}