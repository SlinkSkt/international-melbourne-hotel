<?php
include("inc/db_connect.inc");

// Check if a user is logged in
if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];

    // Check if the uploaded file is an image and meets your requirements
    if (
        $_FILES['image']['error'] == 0 &&    // Check if there's no error
        $_FILES['image']['type'] == "image/jpeg" &&   // Check if it's a JPEG image
        $_FILES['image']['size'] <= 1000000     // Check if the file size is within the limit
    ) {
        // Process other form inputs
        $facilityname = $_POST['facilityname'];
        $description = $_POST['description'];
        $price = $_POST['price'];
        $caption = $_POST['caption'];
        $capacity = $_POST['capacity'];
        $configuration = $_POST['configuration'];

        // Create a path for the uploaded image
        $image = 'images/' . $_FILES['image']['name'];

        // Prepare the SQL query
        $sql = "INSERT INTO facilities (facilityname, description, price, image, caption, capacity, configuration, username) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        // Bind parameters
        $stmt->bind_param("ssdssiss", $facilityname, $description, $price, $image, $caption, $capacity, $configuration, $username);

        // Execute the query
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            // Move the uploaded image to its destination
            move_uploaded_file($_FILES['image']['tmp_name'], $image);
            header("Location: gallery.php");
        } else {
            header("Location: add.php");
        }
    } else {
        header("Location: add.php");
    }
} else {
    // Redirect if the user is not logged in
    header("Location: login.php");
}
