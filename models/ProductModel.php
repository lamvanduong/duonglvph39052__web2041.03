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

     

    
     
    
       
    
}