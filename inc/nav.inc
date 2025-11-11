<nav class="navbar navbar-expand-md navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php"><img id="logo" src="images/logo.jpeg" alt="logo" style="width: 70px; height: 50px;"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mynavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse fs-4 navbar-collapse" id="mynavbar">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="facilities.php">Facilities</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="gallery.php">Gallery</a>
        </li>
        <?php if (isset($_SESSION['username'])) { ?>
          <li class="nav-item">
            <a class="nav-link <?php if ($pageName == "add.php") echo "active"; ?>" href="add.php">Add A Facility</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php if ($pageName == "logout.php") echo "active"; ?>" href="logout.php">Logout</a>
          </li>
        <?php } else { ?>
          <li class="nav-item">
            <a class="nav-link <?php if ($pageName == "register.php") echo "active"; ?>" href="register.php">Register</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?php if ($pageName == "login.php") echo "active"; ?>" href="login.php">Login</a>
          </li>
        <?php } ?>
      </ul>
      <form class="d-flex">
        <input class="form-control me-2" type="text" placeholder="Search">
        <button class="btn btn-primary" type="button">Search</button>
      </form>
    </div>
  </div>
</nav>

<?php
if (isset($_SESSION['usrmsg'])) { ?>
  <div class="alert alert-success alert-dismissible fade show">
    <button type="button" class="close-button" onclick="closeMessage(this)">×</button>
    <strong>Success!</strong>
    <?php print $_SESSION['usrmsg'];
    unset($_SESSION['usrmsg']); ?>
  </div>
<?php } ?>

<?php
if (isset($_SESSION['err'])) { ?>
  <div class="alert alert-danger alert-dismissible fade show">
    <button type="button" class="close-button" onclick="closeMessage(this)">×</button>
    <strong>Error!</strong>
    <?php print $_SESSION['err'];
    unset($_SESSION['err']); ?>
  </div>
<?php } ?>