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

}