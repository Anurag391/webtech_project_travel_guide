<?php
 
class Comment{
 
    private $conn;
 
    public function __construct($db){
 
        $this->conn=$db;
    }
 
    public function getAllComments(){
 
        $query="SELECT comments.*,
                users.name,
                posts.title
                FROM comments
                JOIN users
                ON comments.user_id=users.id
                JOIN posts
                ON comments.post_id=posts.id";
 
        $stmt=$this->conn->prepare($query);
 
        $stmt->execute();
 
        return $stmt;
    }
 
    public function deleteComment($id){
 
        $stmt=$this->conn->prepare(
            "DELETE FROM comments
             WHERE id=:id"
        );
 
        return $stmt->execute([
            ':id'=>$id
        ]);
    }
 
    public function countComments(){
 
        $stmt=$this->conn->prepare(
            "SELECT COUNT(*) as total
             FROM comments"
        );
 
        $stmt->execute();
 
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>