<?php
$page_title = "Edit Facility";
include('inc/db_connect.inc');
include('inc/header.inc');
include('inc/nav.inc');
?>

<main>
  <section id="facility_edit">
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $facility_id = $_POST["facilityid"];
      $facilityname = $_POST["facilityname"];
      $description = $_POST["description"];
      $price = $_POST["price"];
      $caption = $_POST["caption"];
      $capacity = $_POST["capacity"];
      $configuration = $_POST["configuration"];
      $image = null; // Initialize to null

      // Handle image upload if a new image is provided
      if ($_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image = 'images/' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
      } else {
        // If no new image is provided, keep the existing image
        $sqlGetImage = "SELECT image FROM facilities WHERE facilityid = ?";
        $stmtGetImage = $conn->prepare($sqlGetImage);
        $stmtGetImage->bind_param("i", $facility_id);
        $stmtGetImage->execute();
        $stmtGetImage->bind_result($currentImage);
        $stmtGetImage->fetch();
        $image = $currentImage;
        $stmtGetImage->close(); // Close the previous query
      }

      // Perform any necessary validation and sanitization on user inputs.

      // Update the facility record in the database, including image
      $sql = "UPDATE facilities SET facilityname=?, description=?, price=?, caption=?, capacity=?, configuration=?, image=? WHERE facilityid=?";
      $stmt = $conn->prepare($sql);
      $stmt->bind_param("ssdsssss", $facilityname, $description, $price, $caption, $capacity, $configuration, $image, $facility_id);
      $stmt->execute();

      if ($stmt->affected_rows > 0) {
        header("Location: gallery.php");
      } else {
        // Handle the case where the update was not successful, possibly due to validation errors.
        echo "Update failed. Please check your inputs.";
      }
      $stmt->close(); // Close the current query
    } else {
      $facility_id = $_GET["facilityid"];
      $sql = "SELECT * FROM facilities WHERE facilityid = $facility_id";
      $result = $conn->query($sql);
      if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        // Create an HTML form here with fields pre-populated with the existing facility data.
        // Include input fields for editing the facility's information.
        // Use a POST request to submit the edited data back to this script.
    ?>
      <form action="facilities_edit.php" method="post" enctype="multipart/form-data" class="starlabel">
    <input type="hidden" name="facilityid" value="<?php echo $row['facilityid']; ?>">
    <label for="facilityname" class="required">Facility Name:</label>
    <input type="text" id="input" name="facilityname" value="<?php echo $row['facilityname']; ?>" required>

    <label for="description" class="required">Description:</label>
    <input type="text" id="input" name="description" value="<?php echo $row['description']; ?>" required>

    <label for="image">Select an Image:</label>
    <input type="file" name="image"><i>Leave blank to keep the existing image or upload a new one</i><br><br>

    <label for="caption" class="required">Image Caption:</label>
    <input type="text" id="input" name="caption" value="<?php echo $row['caption']; ?>" required>

    <label for="capacity" class="required">Capacity:</label>
    <input type="text" id="input" name="capacity" value="<?php echo $row['capacity']; ?>" required>

    <label for="price" class="required">Price:</label>
    <input type="number" id="input" name="price" value="<?php echo $row['price']; ?>" required>

    <label for="configuration" class="required">Bed configuration:</label>
    <select id="bed" name="configuration" required>
        <option value="">Choose an option</option>
        <option value="1 Double" <?php if ($row['configuration'] === '1 Double') echo 'selected'; ?>>1 Double</option>
        <option value="1 Queen" <?php if ($row['configuration'] === '1 Queen') echo 'selected'; ?>>1 Queen</option>
        <option value="1 King" <?php if ($row['configuration'] === '1 King') echo 'selected'; ?>>1 King</option>
        <option value="2 King" <?php if ($row['configuration'] === '2 King') echo 'selected'; ?>>2 Single</option>
        <option value="2 Single" <?php if ($row['configuration'] === '2 Single') echo 'selected'; ?>>2 Single</option>
    </select>

    <button class="submitinput" type="submit" value="submit"> 
        <span class="material-symbols-outlined"></span> Save Changes 
    </button>
</form>


    <?php
      } else {
        echo "Facility not found.";
      }
    }
    ?>
  </section>
</main>

<?php
include("inc/footer.inc");
?>
