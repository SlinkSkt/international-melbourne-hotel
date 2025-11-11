<?php
include('inc/db_connect.inc');
include('inc/header.inc');
include('inc/nav.inc');
?>

<main>
    <h3>Melbourne has a lot to offer!</h3>
    <p>AND WHAT BETTER WAY TO DISCOVER MELBOURNE... YOUR OWN WAY. MELBOURNE INTERNATIONAL HOTEL CAN SERVE AS A PERFECT GATEWAY. WE CATER FOR EITHER PLEASURE OR BUSINESS STAYS.<br>ARE YOU READY TO EXPLORE?</p>

    <section id="gallery">
        <div class="form-group"> <!-- Wrap the dropdown in a form group -->
            <label for="bedCategory">Filter by Bed Configuration:</label>
            <select id="bedCategory" class="form-select"> <!-- Add Bootstrap classes -->
                <option value="all">All</option>
                <option value="1 Double">1 Double</option>
                <option value="1 Queen">1 Queen</option>
                <option value="1 King">1 King</option>
                <option value="2 King">2 King</option>
                <option value="2 Single">2 Single</option>

            </select>
        </div>

        <div class="album py-5 bg-body-tertiary">
            <div class="container">
                <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 g-3">
                    <?php
                    $sql = "select * from facilities";
                    $result = $conn->query($sql);
                    while ($row = $result->fetch_array()) {
                        echo '<div class="col facility" data-category="' . $row["configuration"] . '">';
                        echo '<div class="card shadow-sm">';
                        echo '<a href="details.php?facilityid=' . $row["facilityid"] . '">';
                        echo '<img src="' . $row["image"] . '" alt="' . $row["caption"] . '" class="bd-placeholder-img card-img-top" width="100%" height="225">';
                        echo '</a>';
                        echo '<div class="card-body">';
                        echo '<h3 class="card-text">' . $row["facilityname"] . '</h3>';
                        echo '</div>';
                        echo '</div>';
                        echo '</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </section>
</main>

<?php
include('inc/footer.inc');
?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const bedCategorySelect = document.getElementById('bedCategory');
        const facilities = document.querySelectorAll('.facility');

        bedCategorySelect.addEventListener('change', function () {
            const selectedCategory = bedCategorySelect.value;
            
            facilities.forEach(function (facility) {
                const category = facility.getAttribute('data-category');

                if (selectedCategory === 'all' || selectedCategory === category) {
                    facility.style.display = 'block';
                } else {
                    facility.style.display = 'none';
                }
            });
        });
    });
</script>
