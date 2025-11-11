<?php
    include('inc\db_connect.inc');
    include('inc\header.inc');
    include('inc\nav.inc');
?>



</head>
    <main>
        <h3 id="facintro"> Discover Melbourne your own way!</h3>
        <p>WE KNOW EVERYBODY  HAS ITS OWN STYLE AND FAVOURITE WAY TO SPEND THEIR LEASURE TIME. MELBOURNE INTERNATIONAL HOTEL HAS FACILITIES THAT WILL SATISFIYING YOUR PERSONAL<br>OR BUSINESS NEEDS</p>   
    <img src="images/southgatetowilliamstownferry.jpeg" alt="brige" id="brige"> 
    <div class="container" >
    <table class="table table-striped table-responsive" id="table-container">
        <thead>
            <tr>
                <th>FACILITY TYPE</th>
                <th>CAPACITY</th>
                <th>BED CONFIGURATION</th>
                <th>PRICE</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "select * from facilities";
            $result = $conn->query($sql);
            while ($row = $result->fetch_assoc()) {
                $price = "POS";
                if ($row["price"] > 0) {
                    $price = '$' . $row["price"];
                }
                echo <<<CDATA
                <tr>
                    <td><a href="details.php?facilityid={$row["facilityid"]}">{$row["facilityname"]}</a></td>
                    <td>{$row["capacity"]}</td>
                    <td>{$row["configuration"]}</td>
                    <td>$price</td>
                </tr>
                CDATA;
            }
            ?>
        </tbody>
    </table>
</div>


        </table>
    </main>
<br> 

<?php
    include('inc\footer.inc');
?>