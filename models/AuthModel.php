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
}