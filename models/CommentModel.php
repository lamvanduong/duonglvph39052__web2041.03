<?php

class CommentModel extends BaseModel {

     public function getAll() {
    $sql = "
        SELECT c.*,
               u.username AS user_name,
               p.name AS product_name
        FROM comments c
        LEFT JOIN users u ON c.user_id = u.id
        LEFT JOIN products p ON c.product_id = p.id
    ";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
    }

    public function delete($id){
        $sql = "DELETE FROM `comments` WHERE id = $id";
         $stml = $this->pdo->prepare($sql);
          $stml->execute();
    }

    public function find($id){
       $sql ="SELECT * FROM `comments` WHERE id = $id";
         $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function getByProductId($productId) {
        $sql = "SELECT c.*, u.username AS user_name
                FROM comments c
                LEFT JOIN users u ON c.user_id = u.id
                WHERE c.product_id = :product_id
                ORDER BY c.id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':product_id' => $productId]);
        return $stmt->fetchAll();
    }

public function updateStatus($id, $status) {
    $sql = "UPDATE `comments` SET `status` = :status WHERE `id` = :id";
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
        ':status' => $status,
        ':id' => $id
    ]);
}


    
}