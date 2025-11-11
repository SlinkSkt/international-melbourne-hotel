<?php
$page_title = "Details of the facilities";
include('inc/db_connect.inc');
include('inc/header.inc');
include('inc/nav.inc');
?>

<main>
    <section id="facilitiesdetail">
        <?php
        $sql = "select * from facilities where facilityid = {$_GET["facilityid"]}";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()) {
            $price = "POS";
            if ($row["price"] > 0) {
                $price = '$' . $row["price"];
            }
            echo '<p><img src="' . $row["image"] . '"></p>';
            echo '<span id="detail123" class="material-symbols-outlined">bed</span>';
            echo '<div id="detail1234">' . $row["configuration"] . '</div>';
            echo '<span id="detail123" class="material-symbols-outlined">account_balance_wallet</span>';
            echo '<div id="detail1234">' . $price . '</div>';
            echo '<p id="TYPE">' . $row["facilityname"];
            '</p>';
            echo '<br>';
            echo '<p id="almost">' . $row["description"];
            '</p>';

            if (isset($_SESSION['username'])) {
                // Only display the "Edit" and "Delete" buttons when the user is logged in.
                echo '<p>';
                echo '<a class="btn btn-primary " href="facilities_edit.php?facilityid=' . $row["facilityid"] . '">Edit</a>';
                echo '<a class="btn btn-danger" href="facilities_delete.php?facilityid=' . $row["facilityid"] . '">Delete</a>';
                echo '</p>';
            }
        }
        ?>
    </section>
</main>
</body>
<?php
include("inc/footer.inc");
?>