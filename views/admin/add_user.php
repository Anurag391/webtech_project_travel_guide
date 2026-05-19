<?php

session_start();

?>
 
<link rel="stylesheet"

href="/webtech_project_travel_guide/public/css/style.css">
 
<div class="container">
 
<div class="card">
 
<h2>Add User</h2>
 
<?php if(isset($_GET['success'])): ?>
 
<div class="success">
 
User Added Successfully
 
</div>
 
<?php endif; ?>
 
<?php if(isset($_GET['error'])): ?>
 
<div class="error">
 
<?= htmlspecialchars($_GET['error']) ?>
 
</div>
 
<?php endif; ?>
 
<form

method="POST"

action="/webtech_project_travel_guide/controllers/AdminController.php"

onsubmit="return validateUserForm()">
 
<input type="hidden"

name="token"

value="<?= $_SESSION['token'] ?>">
 
<input

type="text"

name="name"

id="name"

placeholder="Name">
 
<input

type="email"

name="email"

id="email"

placeholder="Email">
 
<input

type="password"

name="password"

id="password"

placeholder="Password">
 
<select name="role">
 
<option value="user">User</option>
 
<option value="scout">Scout</option>
 
</select>
 
<select name="verified">
 
<option value="1">
 
Verified
 
</option>
 
<option value="0">
 
Not Verified
 
</option>
 
</select>
 
<button

type="submit"

name="add_user"

class="btn-blue">
 
Add User
 
</button>
 
</form>
 
</div>
 
</div>
 
<script src="/webtech_project_travel_guide/public/js/admin.js"></script>
 