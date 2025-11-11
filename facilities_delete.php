<?php
$page_title = "Delete Facility";
include('inc/db_connect.inc');
include('inc/header.inc');
include('inc/nav.inc');
?>

<main>
  <section id="facility_delete">
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
      // Handle form submission here to confirm and delete the facility record from the database.
      $facility_id = $_POST["facilityid"];
      // Ensure $facility_id is properly validated to prevent SQL injection.
      $sql = "DELETE FROM facilities WHERE facilityid = ?";
      $stmt = $conn->prepare($sql);
      $stmt->bind_param("i", $facility_id);
      if ($stmt->execute()) {
        echo "<p>The facility has been successfully deleted.</p>";
      } else {
        echo "<p>Failed to delete the facility. Please try again.</p>";
      }
    } else {
      // Display a confirmation form to delete the facility record.
      $facility_id = $_GET["facilityid"];
      $sql = "SELECT * FROM facilities WHERE facilityid = $facility_id";
      $result = $conn->query($sql);
      if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        // Display information about the facility and a confirmation form.
        echo "<p>Are you sure you want to delete this facility?</p>";
        echo "<p>{$row['facilityname']}</p>";
        // Include a form with a POST request to confirm the deletion.
        echo '<form action="facilities_delete.php" method="post">';
        echo '<input type="hidden" name="facilityid" value="' . $facility_id . '">';
        echo '<button type="submit" class="submitinput">Confirm Deletion</button>';
        echo '</form>';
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
