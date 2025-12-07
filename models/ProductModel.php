<?php 
// Có class chứa các function thực thi tương tác với cơ sở dữ liệu 

class ProductModel extends BaseModel {

        public function getAll(){
            $sql = '
            
            SELECT pro.*, cat.name as cat_name FROM `products` as pro JOIN categories as cat ON pro.category_id = cat.id ORDER BY pro.id DESC;

            ';
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll();
        }

        // find 

    //    thông tin sản phẩm

    public function productid(){
        $sql = 'SELECT * FROM `products` WHERE id ';
         $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
    }

        // xóa

        public function delete($id){
           $sql = "DELETE FROM products WHERE id = $id";
           $stml = $this->pdo->prepare($sql);
           $stml->execute();

        }

        // isset
        public function insert($data){
           $sql = "INSERT INTO `products` (`id`, `category_id`, `name`, `description`, `price`, `quantily`, `image`) VALUES 
        (NULL, '".$data["category_id"]."', '".$data["name"]."', '".$data["description"]."',
         '".$data["price"]."', '".$data["quantily"]."', '".$data["image"]."');";
          $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        
        }

          public function find($id) {
        $sql = "SELECT * FROM products WHERE id = $id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetch();
    }

     
    // update

    public function update($id, $data)
{
    $sql = "UPDATE `products` SET 
                `category_id` = '".$data["category_id"]."',
                `name` = '".$data["name"]."',
                `description` = '".$data["description"]."',
                `price` = '".$data["price"]."',
                `quantily` = '".$data["quantily"]."',
                `image` = '".$data["image"]."'
            WHERE id = ".$id."
            ";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute();
}



    
    //  

    public function top4Lastest(){
       $sql = "SELECT * FROM products ORDER BY id DESC LIMIT 4";

       
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    

     public function top4viecount(){
       $sql = "SELECT * FROM products ORDER BY view_count DESC LIMIT 4";

       
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
       
        public function getByCategory($categoryId){
                $sql = "SELECT pro.*, cat.name as cat_name FROM `products` as pro JOIN categories as cat ON pro.category_id = cat.id WHERE pro.category_id = :cat ORDER BY pro.id DESC";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([':cat' => $categoryId]);
                return $stmt->fetchAll();
        }
       
    public function updateViewCount($view_count , $id){

        $sql = "UPDATE products SET view_count = $view_count WHERE id = $id";
         $stmt = $this->pdo->prepare($sql);
          $stmt->execute();
          
    }

    
}