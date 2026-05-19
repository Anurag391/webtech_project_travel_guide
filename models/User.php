<?php
 
class User{
 
    private $conn;
 
    public function __construct($db){
 
        $this->conn=$db;

    }
 
    public function getAllUsers(){
 
        $query="SELECT * FROM users

                WHERE role!='admin'

                ORDER BY id DESC";
 
        $stmt=$this->conn->prepare($query);
 
        $stmt->execute();
 
        return $stmt;

    }
 
    public function addUser(

        $name,

        $email,

        $password,

        $role,

        $verified

    ){
 
        $check=$this->conn->prepare(

            "SELECT id FROM users

             WHERE email=:email"

        );
 
        $check->execute([

            ':email'=>$email

        ]);
 
        if($check->rowCount()>0){
 
            return "exists";

        }
 
        $hash=password_hash(

            $password,

            PASSWORD_DEFAULT

        );
 
        $query="INSERT INTO users

        (

            name,

            email,

            password_hash,

            role,

            is_verified

        )

        VALUES

        (

            :name,

            :email,

            :password,

            :role,

            :verified

        )";
 
        $stmt=$this->conn->prepare($query);
 
        $stmt->execute([

            ':name'=>$name,

            ':email'=>$email,

            ':password'=>$hash,

            ':role'=>$role,

            ':verified'=>$verified

        ]);
 
        return true;

    }
 
    public function toggleVerification($id,$status){
 
        $query="UPDATE users

                SET is_verified=:status

                WHERE id=:id";
 
        $stmt=$this->conn->prepare($query);
 
        return $stmt->execute([

            ':status'=>$status,

            ':id'=>$id

        ]);

    }
 
    public function deleteUserCascade($id){
 
        $this->conn->prepare(

            "DELETE FROM comments

             WHERE user_id=:id"

        )->execute([

            ':id'=>$id

        ]);
 
        $this->conn->prepare(

            "DELETE FROM wishlist

             WHERE user_id=:id"

        )->execute([

            ':id'=>$id

        ]);
 
        $this->conn->prepare(

            "DELETE FROM post_requests

             WHERE scout_id=:id"

        )->execute([

            ':id'=>$id

        ]);
 
        $this->conn->prepare(

            "DELETE FROM posts

             WHERE scout_id=:id"

        )->execute([

            ':id'=>$id

        ]);
 
        $stmt=$this->conn->prepare(

            "DELETE FROM users

             WHERE id=:id"

        );
 
        return $stmt->execute([

            ':id'=>$id

        ]);

    }
 
    public function countUsers(){
 
        $stmt=$this->conn->prepare(

            "SELECT role,

             COUNT(*) as total

             FROM users

             GROUP BY role"

        );
 
        $stmt->execute();
 
        return $stmt;

    }

}

?>
 