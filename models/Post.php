<?php
 
class Post{
 
    private $conn;
 
    public function __construct($db){
 
        $this->conn=$db;

    }
 
    public function getPendingRequests(){
 
        $query="SELECT * FROM post_requests

                WHERE status='pending'";
 
        $stmt=$this->conn->prepare($query);
 
        $stmt->execute();
 
        return $stmt;

    }
 
    public function getAllPosts(){
 
        $stmt=$this->conn->prepare(

            "SELECT * FROM posts"

        );
 
        $stmt->execute();
 
        return $stmt;

    }
 
    public function approveRequest($id){
 
        $stmt=$this->conn->prepare(

            "SELECT * FROM post_requests

             WHERE id=:id"

        );
 
        $stmt->execute([

            ':id'=>$id

        ]);
 
        $request=$stmt->fetch(PDO::FETCH_ASSOC);
 
        if(!$request){
 
            return false;

        }
 
        $data=json_decode(

            $request['post_data'],

            true

        );
 
        $insert=$this->conn->prepare(

            "INSERT INTO posts

            (

                scout_id,

                title,

                short_history,

                country,

                genre,

                cost_level,

                travel_medium_info,

                status

            )

            VALUES

            (

                :scout,

                :title,

                :history,

                :country,

                :genre,

                :cost,

                :travel,

                'approved'

            )"

        );
 
        $insert->execute([

            ':scout'=>$request['scout_id'],

            ':title'=>$data['title'],

            ':history'=>$data['short_history'],

            ':country'=>$data['country'],

            ':genre'=>$data['genre'],

            ':cost'=>$data['cost_level'],

            ':travel'=>$data['travel_medium_info']

        ]);
 
        $delete=$this->conn->prepare(

            "DELETE FROM post_requests

             WHERE id=:id"

        );
 
        return $delete->execute([

            ':id'=>$id

        ]);

    }
 
    public function rejectRequest($id){
 
        $stmt=$this->conn->prepare(

            "UPDATE post_requests

             SET status='rejected'

             WHERE id=:id"

        );
 
        return $stmt->execute([

            ':id'=>$id

        ]);

    }
 
    public function deletePostCascade($id){
 
        $deleteComments=$this->conn->prepare(

            "DELETE FROM comments

             WHERE post_id=:id"

        );
 
        $deleteComments->execute([

            ':id'=>$id

        ]);
 
        $deleteWishlist=$this->conn->prepare(

            "DELETE FROM wishlist

             WHERE post_id=:id"

        );
 
        $deleteWishlist->execute([

            ':id'=>$id

        ]);
 
        $deletePost=$this->conn->prepare(

            "DELETE FROM posts

             WHERE id=:id"

        );
 
        return $deletePost->execute([

            ':id'=>$id

        ]);

    }
 
    public function countPosts(){
 
        $stmt=$this->conn->prepare(

            "SELECT COUNT(*) as total

             FROM posts"

        );
 
        $stmt->execute();
 
        return $stmt->fetch(PDO::FETCH_ASSOC);

    }
 
    public function countPending(){
 
        $stmt=$this->conn->prepare(

            "SELECT COUNT(*) as total

             FROM post_requests

             WHERE status='pending'"

        );
 
        $stmt->execute();
 
        return $stmt->fetch(PDO::FETCH_ASSOC);

    }

}

?>
 