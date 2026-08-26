<?php

// ========================================
// LifeDrop - Donation Locations
// ========================================

// Connect to database
require_once "db.php";


// ========================================
// GET ALL DONATION LOCATIONS
// ========================================

$sql = "SELECT * FROM locations";

$result = $conn->query($sql);


// Check if query failed
if (!$result) {

    die("Error retrieving locations: " . $conn->error);

}


// ========================================
// PAGE SETTINGS
// ========================================

$page_title = "Donation Locations | LifeDrop";

$current_page = "locations";

$hide_auth_buttons = false;


// ========================================
// BOOTSTRAP
// ========================================

$extra_head = <<<HTML

<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
>

<style>

    .locations-page {

        background: #f5f7fb;

        min-height: 100vh;

        padding: 50px 20px 70px;

    }


    .locations-header {

        text-align: center;

        margin-bottom: 40px;

    }


    .locations-header h1 {

        color: #172b4d;

        font-size: 34px;

        font-weight: 800;

        margin-bottom: 10px;

    }


    .locations-header p {

        color: #65758b;

        font-size: 15px;

        margin: 0;

    }


    .location-card {

        height: 100%;

        background: #ffffff;

        border: 1px solid #e8ebf0;

        border-radius: 16px;

        box-shadow:
            0 6px 20px
            rgba(23, 43, 77, 0.05);

        transition: 0.2s ease;

    }


    .location-card:hover {

        transform: translateY(-3px);

        box-shadow:
            0 10px 25px
            rgba(23, 43, 77, 0.08);

    }


    .location-card .card-body {

        padding: 25px;

    }


    .location-card h4 {

        color: #ed2945;

        font-size: 19px;

        font-weight: 700;

        margin-bottom: 20px;

    }


    .location-card p {

        color: #65758b;

        font-size: 14px;

        line-height: 1.6;

    }


    .location-card strong {

        color: #172b4d;

    }


    .location-button {

        background: #ed2945;

        border: none;

        color: #ffffff;

        border-radius: 8px;

        padding: 10px 18px;

        font-size: 14px;

        font-weight: 600;

    }


    .location-button:hover {

        background: #d9233d;

        color: #ffffff;

    }


    .no-location {

        max-width: 700px;

        margin: auto;

    }


    @media (max-width: 700px) {

        .locations-page {

            padding: 35px 15px 50px;

        }


        .locations-header h1 {

            font-size: 28px;

        }

    }

</style>

HTML;


// ========================================
// SAME HEADER AS OTHER PAGES
// ========================================

require "includes/header.php";

?>


<!-- ========================================
     LOCATIONS PAGE
======================================== -->

<section class="locations-page">

    <div class="container">


        <!-- PAGE HEADER -->

        <div class="locations-header">

            <h1>
                Blood Donation Locations
            </h1>

            <p>
                Find a nearby hospital or blood donation centre
                to donate blood and save lives.
            </p>

        </div>


        <!-- ========================================
             LOCATIONS SECTION
        ======================================== -->

        <div class="row g-4">


            <?php if ($result->num_rows > 0): ?>


                <?php while ($location = $result->fetch_assoc()): ?>


                    <!-- Location Card -->

                    <div class="col-md-4">

                        <div class="location-card">

                            <div class="card-body">


                                <!-- Hospital Name -->

                                <h4>

                                    <?php

                                    echo htmlspecialchars(
                                        $location['name']
                                    );

                                    ?>

                                </h4>


                                <!-- Address -->

                                <p>

                                    <strong>
                                        Address:
                                    </strong>

                                    <br>

                                    <?php

                                    echo htmlspecialchars(
                                        $location['address']
                                    );

                                    ?>

                                </p>


                                <!-- Phone -->

                                <p>

                                    <strong>
                                        Phone:
                                    </strong>

                                    <br>

                                    <?php

                                    echo htmlspecialchars(
                                        $location['phone']
                                    );

                                    ?>

                                </p>


                                <!-- Opening Hours -->

                                <p>

                                    <strong>
                                        Opening Hours:
                                    </strong>

                                    <br>

                                    <?php

                                    echo htmlspecialchars(
                                        $location['opening_hours']
                                    );

                                    ?>

                                </p>


                                <!-- View Location -->

                                <a
                                    href="<?php

                                    echo htmlspecialchars(
                                        $location['map_url']
                                    );

                                    ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="btn location-button"
                                >

                                    View Location

                                </a>


                            </div>

                        </div>

                    </div>


                <?php endwhile; ?>


            <?php else: ?>


                <!-- No Locations -->

                <div class="col-12">

                    <div
                        class="alert alert-warning text-center no-location"
                    >

                        No blood donation locations are
                        currently available.

                    </div>

                </div>


            <?php endif; ?>


        </div>

    </div>

</section>


<?php

// ========================================
// SAME FOOTER AS OTHER PAGES
// ========================================

require "includes/footer.php";

?>