<?php
$page_title = "Register";
include('inc\db_connect.inc');
include('inc\header.inc');
include('inc\nav.inc');
?>
<div>
    <form action="process_register.php" method="post" class="register-form">
        <div class="form-group">
            <label for="username" class="form-label">Username</label>
            <input type="text" name="username" id="username" class="form-control w-50" placeholder="Enter your new username">
        </div>
        <div class="form-group">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password" class="form-control w-50" placeholder="Enter your new password">
        </div>
        <div class="form-group">
            <input type="submit" class="btn btn-primary" value="Register">
        </div>
    </form>
</div>
<?php
include('inc\footer.inc');
?>