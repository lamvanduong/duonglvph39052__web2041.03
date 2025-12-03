<?php


class CategoryModel extends BaseModel {
    
    public function getAll(){
        $sql = "
                    SELECT c1.*, c2.name AS cat_name 
        FROM categories c1
        LEFT JOIN categories c2 ON c1.category_id = c2.id
        ORDER BY c1.id DESC

        ";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // xóa
    public function find($id){
         $sql = "SELECT * FROM categories WHERE id = $id";
        $stml = $this->pdo->prepare($sql);
        $stml ->execute();
        return $stml->fetch();
    }
    public function delete($id){
        $sql = "DELETE FROM `categories` WHERE id = $id";
        $stml = $this->pdo->prepare($sql);
        $stml->execute();
    }

    //  thêm mới 

   public function insert($data){
   
    $category_id = ($data["category_id"] ?? '') !== '' ? $data["category_id"] : "NULL";

    $sql = "INSERT INTO `categories` (`id`, `name`, `description`, `category_id`) VALUES 
            (NULL, '".$data["name"]."', '".$data["description"]."', ".$category_id.");";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute();
}

// update

    public function update($id,$data){
        $sql = "UPDATE `categories` 
                SET 
                    `name` = '".$data["name"]."', 
                    `description` = '".$data["description"]."', 
                    `category_id` = ".$data["category_id"]." 
                WHERE id = ".$id.";";

        $stml = $this->pdo->prepare($sql);
        $stml ->execute();
    }


}

