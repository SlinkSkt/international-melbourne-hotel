<?php
$page_title = "Add facilities";
include('inc\db_connect.inc');
include('inc\header.inc');
include('inc\nav.inc');
?>






<main>
  <h3>Add a Facility</h3>
  <p>YOU CAN ADD A FACILITY HERE</p>
  <form action="process_add.php" method="post" enctype="multipart/form-data" class="starlabel">
    <label for="facilityname" class="required">Facility Name:</label>
    <input type="text" id="input" name="facilityname" placeholder="Provide a name for the facility" required>

    <label for="description" class="required">Description:</label>
    <input type="text" id="input" name="description" placeholder="Describe the facility briefly" required>

    <label for="image" class="required">Select an Image:</label>
    <input type="file" name="image" required><i>max image size: 500px</i><br><br>

    <label for="caption" class="required">Image Caption:</label>
    <input type="text" id="input" name="caption" placeholder="Describe the image in one word" required>

    <label for="capacity" class="required">Capacity:</label>
    <input type="text" id="input" name="capacity" placeholder="A max number of people" required>

    <label for="price" class="required">Price:</label>
    <input type="number" id="input" name="price" placeholder="$0.00" required>

    <label for="configuration" class="required">Bed configuration:</label>
    <select id="bed" name="configuration" required>
      <option value="">Choose an option</option>
      <option value="1 Double">1 Double</option>
      <option value="1 Queen">1 Queen</option>
      <option value="1 King">1 King</option>
      <option value="2 King">2 Single</option>
      <option value="2 Single">2 Single</option>
    </select>




    <button class="submitinput" type="submit" value="submit"> <span class="material-symbols-outlined"> &#xf14a
      </span> submit </button>
    <button class="clearinput" type="reset" value="clear"><span class="material-symbols-outlined"> close
      </span> clear </button>

  </form>
</main>

<?php
include('inc\footer.inc');
?>