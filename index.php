<?php
include('inc\db_connect.inc');
include('inc\header.inc');
include('inc\nav.inc');
?>

<body id="indexbd">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div id="demo" class="carousel slide w-100 mx-auto" data-bs-ride="carousel">
                    <!-- Indicators/dots -->
                    <div class="carousel-indicators">
                        <button type="button" data-bs-target="#demo" data-bs-slide-to="0" class="active"></button>
                        <button type="button" data-bs-target="#demo" data-bs-slide-to="1"></button>
                        <button type="button" data-bs-target="#demo" data-bs-slide-to="2"></button>
                        <button type="button" data-bs-target="#demo" data-bs-slide-to="3"></button>
                    </div>

                    <!-- The slideshow/carousel -->
                    <div class="carousel-inner">
                        <?php
                        $sql = "SELECT * FROM facilities ORDER BY facilityid DESC LIMIT 5";
                        $result = $conn->query($sql);
                        $active = 'active';

                        while ($row = $result->fetch_assoc()) {
                            echo <<<CDATA
                            <div class="carousel-item $active">
                                <img src="{$row['image']}" alt="{$row['caption']}" class="img-fluid d-block w-100" style="width:100%">
                            </div>
                            CDATA;
                            $active = '';
                        }
                        ?>
                    </div>

                    <!-- Left and right controls/icons -->
                    <button class="carousel-control-prev" type="button" data-bs-target="#demo" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#demo" data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
            </div>

            <div class="col-md-6">
                <main>
                    <h1>INTERNATIONAL<br> MELBOURNE<br>HOTEL</h1>
                    <h5 id="WELCOME">WELCOME TO<br>MELBOURNE</h5>
                </main>
            </div>
        </div>
    </div>
    <div class="bg-light p-100 col-md-100 mb-20">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 col-md-6">
                    <input id="search" type="text" class="form-control" placeholder="I AM LOOKING FOR....">
                </div>
                <div class="col-12 col-md-6">
                    <div class="input-group">
                        <input id="search" type="text" class="form-control" placeholder="Select your fav way">
                        <button class="btn btn-primary" type="button">Search</button>
                    </div>
                </div>
            </div>
        </div>


        <form>
            <div class="lines2">
                <h1>Welcome to Our Melbourne Hotel</h1>
                <h2>Nestled in the heart of Australia's vibrant and cosmopolitan city, our Melbourne hotel offers a welcoming embrace to travelers from around the world. Known for its blend of modern innovation and rich cultural heritage, Melbourne sets the stage for an unforgettable stay.

                    As you step into our hotel, you'll find an oasis of comfort and style. Our rooms and suites, adorned with contemporary decor, provide a peaceful sanctuary from the hustle and bustle of the city. Each room is thoughtfully designed to offer the utmost relaxation.</h2>
            </div>

    </div>
    </form>

    </div>

    <?php
    include('inc\footer.inc');
    ?>