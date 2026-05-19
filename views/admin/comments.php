<?php
 
require_once '../../config/database.php';
require_once '../../models/Comment.php';
 
$db=(new Database())->connect();
 
$commentModel=new Comment($db);
 
$comments=$commentModel->getAllComments();
 
?>
 
<link rel="stylesheet"
href="/webtech_project_travel_guide/public/css/style.css">
 
<div class="container">
 
<h1>Comment Moderation</h1>
 
<div class="card">
 
<table>
 
<tr>
 
<th>ID</th>
<th>Post</th>
<th>User</th>
<th>Comment</th>
<th>Date</th>
<th>Action</th>
 
</tr>
 
<?php while($comment=$comments->fetch(PDO::FETCH_ASSOC)): ?>
 
<tr>
 
<td>
<?= htmlspecialchars($comment['id']) ?>
</td>
 
<td>
<?= htmlspecialchars($comment['title']) ?>
</td>
 
<td>
<?= htmlspecialchars($comment['name']) ?>
</td>
 
<td>
<?= htmlspecialchars($comment['content']) ?>
</td>
 
<td>
<?= htmlspecialchars($comment['created_at']) ?>
</td>
 
<td>
 
<button
class="btn-red"
onclick="deleteComment(
<?= $comment['id'] ?>
)">
 
Delete
 
</button>
 
</td>
 
</tr>
 
<?php endwhile; ?>
 
</table>
 
</div>
 
</div>
 
<script src="/webtech_project_travel_guide/public/js/admin.js"></script>