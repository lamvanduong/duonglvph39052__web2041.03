<?php

class UserModel extends BaseModel {
    public function getAll(){
        $sql = "SELECT * FROM users";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // xóa user

    public function delete($id){
        $sql = "DELETE FROM `users` WHERE id = $id";
    $stmt = $this->pdo->prepare($sql);
    $stmt ->execute();
    }

    public function find($id){
        $sql =" SELECT * FROM `users` WHERE id =$id";
        $stmt = $this->pdo->prepare($sql);
        $stmt -> execute();
        return $stmt->fetch();
    }

    // sửa

public function insert($data){
    $sql = "INSERT INTO `users`(`id`, `username`, `password`, `email`, `is_main`) 
            VALUES (NULL,
                    '".$data['username']."',
                    '".$data['password']."',
                    '".$data['email']."',
                    '".$data['is_main']."')";
                    
    $stmt = $this->pdo->prepare($sql);
    $stmt->execute();
}

// 
public function update($id, $data){
    $sql = "UPDATE users SET 
                username = :username,
                password = :password,
                email    = :email,
                is_main  = :is_main
            WHERE id = :id";

    $stmt = $this->pdo->prepare($sql);
    $stmt->execute([
        ':username' => $data['username'],
        ':password' => $data['password'],
        ':email'    => $data['email'],
        ':is_main'  => $data['is_main'],
        ':id'       => $id
    ]);
}




}