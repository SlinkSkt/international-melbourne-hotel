<?php
$page_title = "Login";
include('inc/db_connect.inc');
include('inc/header.inc');
include('inc/nav.inc');
?>

<form action="process_login.php" method="post" class="login-form">
    <div class="form-group">
        <label for="username">Username</label>
        <input type="text" name="username" id="username" class="form-control" placeholder="Enter your username">
    </div>
    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password">
    </div>
    <div class="form-group">
        <input type="submit" value="Login" class="btn btn-primary">
    </div>
</form>

<?php
include('inc/footer.inc');
?>