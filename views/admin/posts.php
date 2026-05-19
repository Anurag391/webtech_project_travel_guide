<?php
 
require_once '../../config/database.php';
require_once '../../models/Post.php';
 
$db=(new Database())->connect();
 
$postModel=new Post($db);
 
$pendingRequests=$postModel->getPendingRequests();
 
$posts=$postModel->getAllPosts();
 
?>
 
<link rel="stylesheet"
href="/webtech_project_travel_guide/public/css/style.css">
 
<div class="container">
 
<h1>Post Moderation</h1>
 
<div class="card">
 
<h2>Pending Requests</h2>
 
<table>
 
<tr>
 
<th>ID</th>
<th>Scout ID</th>
<th>Status</th>
<th>Actions</th>
 
</tr>
 
<?php while($request=$pendingRequests->fetch(PDO::FETCH_ASSOC)): ?>
 
<tr>
 
<td>
<?= htmlspecialchars($request['id']) ?>
</td>
 
<td>
<?= htmlspecialchars($request['scout_id']) ?>
</td>
 
<td>
<?= htmlspecialchars($request['status']) ?>
</td>
 
<td>
 
<button
class="btn-green"
onclick="approveRequest(
<?= $request['id'] ?>
)">
 
Approve
 
</button>
 
<button
class="btn-red"
onclick="rejectRequest(
<?= $request['id'] ?>
)">
 
Reject
 
</button>
 
</td>
 
</tr>
 
<?php endwhile; ?>
 
</table>
 
</div>
 
<div class="card">
 
<h2>All Posts</h2>
 
<table>
 
<tr>
 
<th>ID</th>
<th>Title</th>
<th>Country</th>
<th>Genre</th>
<th>Cost</th>
<th>Status</th>
<th>Action</th>
 
</tr>
 
<?php while($post=$posts->fetch(PDO::FETCH_ASSOC)): ?>
 
<tr>
 
<td>
<?= htmlspecialchars($post['id']) ?>
</td>
 
<td>
<?= htmlspecialchars($post['title']) ?>
</td>
 
<td>
<?= htmlspecialchars($post['country']) ?>
</td>
 
<td>
<?= htmlspecialchars($post['genre']) ?>
</td>
 
<td>
<?= htmlspecialchars($post['cost_level']) ?>
</td>
 
<td>
<?= htmlspecialchars($post['status']) ?>
</td>
 
<td>
 
<a href="/webtech_project_travel_guide/controllers/AdminController.php?delete_post=<?= $post['id'] ?>">
 
<button class="btn-red">
 
Delete
 
</button>
 
</a>
 
</td>
 
</tr>
 
<?php endwhile; ?>
 
</table>
 
</div>
 
</div>
 
<script src="/webtech_project_travel_guide/public/js/admin.js"></script>