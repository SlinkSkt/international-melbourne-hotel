<footer>
    <div id='loginbar'>
        <?php
        if (isset($_SESSION['username'])) {
            echo 'Logged in as ' . $_SESSION['username'] . ' &bull; <a href="user.php">User Gallery</a>';
        } else {
            echo '<a href="login.php">Click here to log in</a>';
        }
        ?>
    </div>
    <a>&copy; COPYRIGHT s3894630. ALL RIGHTS RESERVED | DESIGNED FOR MELBOURNE INTERNATIONAL HOTEL</a>
</footer>
</body>

</html>