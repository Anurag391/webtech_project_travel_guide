<?php
 
session_start();
 
if(

    !isset($_SESSION['role']) ||

    $_SESSION['role']!=='admin'

){

    header("Location: ../index.php");

    exit();

}
 
if(empty($_SESSION['token'])){
 
    $_SESSION['token']=bin2hex(

        random_bytes(32)

    );

}
 
require_once '../config/database.php';

require_once '../models/User.php';

require_once '../models/Post.php';

require_once '../models/Comment.php';
 
$db=(new Database())->connect();
 
$userModel=new User($db);
 
$postModel=new Post($db);
 
$commentModel=new Comment($db);
 
if(isset($_POST['add_user'])){
 
    if(

        !isset($_POST['token']) ||

        $_POST['token']!=$_SESSION['token']

    ){
 
        header(

        "Location: ../views/admin/add_user.php?error=CSRF Failed"

        );
 
        exit();

    }
 
    $name=trim($_POST['name']);
 
    $email=trim($_POST['email']);
 
    $password=trim($_POST['password']);
 
    $role=trim($_POST['role']);
 
    $verified=trim($_POST['verified']);
 
    if(

        empty($name) ||

        empty($email) ||

        empty($password)

    ){
 
        header(

        "Location: ../views/admin/add_user.php?error=All Fields Required"

        );
 
        exit();

    }
 
    if(

        !filter_var(

            $email,

            FILTER_VALIDATE_EMAIL

        )

    ){
 
        header(

        "Location: ../views/admin/add_user.php?error=Invalid Email"

        );
 
        exit();

    }
 
    if(strlen($password)<8){
 
        header(

        "Location: ../views/admin/add_user.php?error=Password Minimum 8 Characters"

        );
 
        exit();

    }
 
    $result=$userModel->addUser(

        $name,

        $email,

        $password,

        $role,

        $verified

    );
 
    if($result=="exists"){
 
        header(

        "Location: ../views/admin/add_user.php?error=Email Already Exists"

        );
 
        exit();

    }
 
    header(

    "Location: ../views/admin/users.php?success=1"

    );
 
    exit();

}
 
if(isset($_GET['delete_user'])){
 
    $id=$_GET['delete_user'];
 
    if($_SESSION['user_id']==$id){
 
        die("Cannot delete own account");

    }
 
    $userModel->deleteUserCascade($id);
 
    header(

    "Location: ../views/admin/users.php"

    );
 
    exit();

}
 
if(isset($_GET['delete_post'])){
 
    $postModel->deletePostCascade(

        $_GET['delete_post']

    );
 
    header(

    "Location: ../views/admin/posts.php"

    );
 
    exit();

}
 
if(isset($_POST['toggle_verify'])){
 
    header('Content-Type: application/json');
 
    $userModel->toggleVerification(

        $_POST['id'],

        $_POST['status']

    );
 
    echo json_encode([

        'success'=>true

    ]);
 
    exit();

}
 
if(isset($_POST['approve_request'])){
 
    header('Content-Type: application/json');
 
    $postModel->approveRequest(

        $_POST['id']

    );
 
    echo json_encode([

        'success'=>true

    ]);
 
    exit();

}
 
if(isset($_POST['reject_request'])){
 
    header('Content-Type: application/json');
 
    $postModel->rejectRequest(

        $_POST['id']

    );
 
    echo json_encode([

        'success'=>true

    ]);
 
    exit();

}
 
if(isset($_POST['delete_comment'])){
 
    header('Content-Type: application/json');
 
    $commentModel->deleteComment(

        $_POST['id']

    );
 
    echo json_encode([

        'success'=>true

    ]);
 
    exit();

}
 
$users=$userModel->getAllUsers();
 
$posts=$postModel->getAllPosts();
 
$pending=$postModel->countPending();
 
$comments=$commentModel->countComments();
 
include '../views/admin/dashboard.php';
 
?>
 