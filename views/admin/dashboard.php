<link rel="stylesheet"

href="/webtech_project_travel_guide/public/css/style.css">
 
<div class="container">
 
    <h1>Admin Dashboard</h1>
 
    <div class="card">
 
        <a href="/webtech_project_travel_guide/views/admin/add_user.php">
<button class="btn-blue">

                Add User
</button>
</a>
 
        <a href="/webtech_project_travel_guide/views/admin/users.php">
<button class="btn-green">

                Manage Users
</button>
</a>
 
        <a href="/webtech_project_travel_guide/views/admin/posts.php">
<button class="btn-blue">

                Moderate Posts
</button>
</a>
 
        <a href="/webtech_project_travel_guide/views/admin/comments.php">
<button class="btn-red">

                Moderate Comments
</button>
</a>
 
    </div>
 
    <div class="card">
 
        <h2>Summary</h2>
 
        <p>

            Pending Requests :
<?= htmlspecialchars($pending['total']) ?>
</p>
 
        <p>

            Comments :
<?= htmlspecialchars($comments['total']) ?>
</p>
 
    </div>
 
</div>
 