<?php
include('inc/db_connect.inc');
include('inc/header.inc');
include('inc/nav.inc');
?>

<h1>
    <?php
    if (isset($_SESSION['username'])) {
        echo $_SESSION['username'] . "'s Gallery";
    } else {
        echo 'User Gallery';
    }
    ?>
</h1>

<?php
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];

    // Prepare and execute a query to retrieve facilities by username
    $sql = "SELECT * FROM facilities WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo '<div class="container mt-5">';
        echo '<div class="row row-cols-1 row-cols-md-3 g-3">';

        while ($row = $result->fetch_assoc()) {
            echo '<div class="col">';
            echo '<div class="card shadow-sm">';
            echo '<img src="' . $row['image'] . '" alt="' . $row['caption'] . '" class="bd-placeholder-img card-img-top" width="100%" height="225">';
            echo '<div class="card-body">';
            echo '<h3 class="card-text">' . $row['facilityname'] . '</h3>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }

        echo '</div>';
        echo '</div>';
    } else {
        echo 'No facilities uploaded by this user.';
    }
} else {
    echo 'Please log in to view your gallery.';
}
?>

<?php
include('inc/footer.inc');
?>