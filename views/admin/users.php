<?php
 
require_once '../../config/database.php';

require_once '../../models/User.php';
 
$db=(new Database())->connect();
 
$userModel=new User($db);
 
$users=$userModel->getAllUsers();
 
?>
 
<link rel="stylesheet"

href="/webtech_project_travel_guide/public/css/style.css">
 
<div class="container">
 
<h1>Manage Users</h1>
 
<?php if(isset($_GET['success'])): ?>
 
<div class="success">
 
User Added Successfully
 
</div>
 
<?php endif; ?>
 
<div class="card">
 
<table>
 
<tr>
 
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Role</th>
<th>Verified</th>
<th>Action</th>
 
</tr>
 
<?php while($user=$users->fetch(PDO::FETCH_ASSOC)): ?>
 
<tr>
 
<td>
 
<?= htmlspecialchars($user['id']) ?>
 
</td>
 
<td>
 
<?= htmlspecialchars($user['name']) ?>
 
</td>
 
<td>
 
<?= htmlspecialchars($user['email']) ?>
 
</td>
 
<td>
 
<?= htmlspecialchars($user['role']) ?>
 
</td>
 
<td>
 
<?php if($user['is_verified']==1): ?>
 
Verified
 
<?php else: ?>
 
Not Verified
 
<?php endif; ?>
 
</td>
 
<td>
 
<button

class="btn-green"

onclick="toggleVerify(
<?= $user['id'] ?>,
<?= $user['is_verified']==1 ? 0 : 1 ?>

)">
 
Toggle Verify
 
</button>
 
<a href="/webtech_project_travel_guide/controllers/AdminController.php?delete_user=<?= $user['id'] ?>">
 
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
 