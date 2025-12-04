<?php

class  AuthModel extends BaseModel {
   public function findByUsername($username){
       $sql = "SELECT * FROM users WHERE username = :username LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':username' => $username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
       
    }

   
    public function findByIdentifier($identifier){
        $sql = "SELECT * FROM users WHERE username = :id OR email = :id LIMIT 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $identifier]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Insert a new user into the database
     */
    public function insert($data){
        $sql = "INSERT INTO users (username, email, password, is_main, status) 
                VALUES (:username, :email, :password, :is_main, :status)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':username' => $data['username'],
            ':email' => $data['email'],
            ':password' => $data['password'], // Should be already hashed
            ':is_main' => 0, // New users are regular users by default
            ':status' => 0   // New users are active by default
        ]);
    }
}