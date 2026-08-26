<?php

session_start();

include "db.php";


/* =====================================================
   LOGIN CHECK
===================================================== */

if (!isset($_SESSION["donor_id"]) || empty($_SESSION["donor_id"])) {

    header("Location: login.php");
    exit();
}


/* =====================================================
   VARIABLES
===================================================== */

$success = "";
$error = "";

$donor_id = $_SESSION["donor_id"];


/* =====================================================
   GET DONOR INFORMATION
===================================================== */

$sql = "SELECT donor_id, name, email, blood_type, contact
        FROM donors
        WHERE donor_id = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {

    die("Database error: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "i", $donor_id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$donor = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);


/* =====================================================
   DONOR NOT FOUND
===================================================== */

if (!$donor) {

    $_SESSION = [];

    session_destroy();

    header("Location: login.php");
    exit();
}


/* =====================================================
   GET DONATION LOCATIONS
===================================================== */

$locations_result = mysqli_query($conn, "SELECT name, opening_hours FROM locations ORDER BY name ASC");

$donation_locations = [];

if ($locations_result) {

    while ($loc_row = mysqli_fetch_assoc($locations_result)) {

        $donation_locations[] = $loc_row;
    }
}


/* =====================================================
   BOOKING SUBMISSION
===================================================== */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $location = trim($_POST["location"] ?? "");
    $booking_date = trim($_POST["booking_date"] ?? "");
    $booking_time = trim($_POST["booking_time"] ?? "");

    if (
        empty($location) ||
        empty($booking_date) ||
        empty($booking_time)
    ) {

        $error = "Please fill in all booking details.";
    } elseif ($booking_date < date("Y-m-d")) {

        $error = "Booking date cannot be earlier than today.";
    } else {

        /*
         * IMPORTANT:
         * This section only attempts to insert if the
         * bookings table exists.
         */

        $check_table = mysqli_query(
            $conn,
            "SHOW TABLES LIKE 'bookings'"
        );

        if (!$check_table || mysqli_num_rows($check_table) === 0) {

            $error = "Booking system is not available yet.";
        } else {

            /* =====================================================
               90-DAY DONATION GAP CHECK
            ===================================================== */

            $canBook = true;

            $gap_stmt = mysqli_prepare(
                $conn,
                "SELECT booking_date
                 FROM bookings
                 WHERE donor_id = ?
                 ORDER BY booking_date DESC
                 LIMIT 1"
            );

            if ($gap_stmt) {

                mysqli_stmt_bind_param($gap_stmt, "i", $donor_id);
                mysqli_stmt_execute($gap_stmt);

                $gap_result = mysqli_stmt_get_result($gap_stmt);

                if ($last_row = mysqli_fetch_assoc($gap_result)) {

                    $last_date = new DateTime($last_row["booking_date"]);
                    $new_date = new DateTime($booking_date);

                    $interval = abs($new_date->diff($last_date)->days);

                    if ($interval < 90) {

                        $canBook = false;

                        $days_left = 90 - $interval;

                        $error = "You need to wait $days_left more day(s) from your last booking before you can donate again.";
                    }
                }

                mysqli_stmt_close($gap_stmt);
            }

            /*
             * Use the actual columns required by the
             * existing booking system.
             */

            if ($canBook) {

                $sql = "INSERT INTO bookings
                        (donor_id, location, booking_date, booking_time)
                        VALUES (?, ?, ?, ?)";

                $stmt = mysqli_prepare($conn, $sql);

                if ($stmt) {

                    mysqli_stmt_bind_param(
                        $stmt,
                        "isss",
                        $donor_id,
                        $location,
                        $booking_date,
                        $booking_time
                    );

                    if (mysqli_stmt_execute($stmt)) {

                        $success = "Donation booking submitted successfully.";
                    } else {

                        $error = "Unable to submit booking. Please try again.";
                    }

                    mysqli_stmt_close($stmt);
                } else {

                    $error = "Unable to prepare booking.";
                }
            }
        }
    }
}


/* =====================================================
   PAGE SETTINGS
===================================================== */

$page_title = "Book a Donation | LifeDrop";

$current_page = "booking";

$hide_auth_buttons = false;


/* =====================================================
   HEADER
===================================================== */

require "includes/header.php";

?>

<style>
    /* =====================================================
   BOOKING PAGE
===================================================== */

    .booking-page {

        background: #f5f7fb;

        min-height: 100vh;

        padding: 50px 20px 70px;

    }


    .booking-container {

        max-width: 900px;

        margin: auto;

    }


    .booking-header {

        margin-bottom: 30px;

    }


    .booking-header h1 {

        color: #172b4d;

        font-size: 34px;

        font-weight: 800;

        margin: 0 0 8px;

    }


    .booking-header p {

        color: #65758b;

        margin: 0;

        font-size: 15px;

    }


    /* =====================================================
   CARD
===================================================== */

    .booking-card {

        background: white;

        border: 1px solid #e8ebf0;

        border-radius: 18px;

        padding: 35px;

        box-shadow:
            0 6px 20px rgba(23, 43, 77, 0.05);

    }


    /* =====================================================
   DONOR INFO
===================================================== */

    .donor-summary {

        background: #fff4f5;

        border: 1px solid #ffd5da;

        border-radius: 14px;

        padding: 20px;

        margin-bottom: 30px;

    }


    .donor-summary-title {

        color: #ed2945;

        font-size: 14px;

        font-weight: 800;

        margin-bottom: 14px;

    }


    .donor-summary-grid {

        display: grid;

        grid-template-columns:
            repeat(3, 1fr);

        gap: 15px;

    }


    .summary-item span {

        display: block;

    }


    .summary-label {

        color: #65758b;

        font-size: 12px;

        margin-bottom: 4px;

    }


    .summary-value {

        color: #172b4d;

        font-size: 14px;

        font-weight: 700;

    }


    /* =====================================================
   FORM
===================================================== */

    .form-group {

        margin-bottom: 22px;

    }


    .form-label {

        display: block;

        color: #172b4d;

        font-size: 14px;

        font-weight: 700;

        margin-bottom: 8px;

    }


    .form-control {

        width: 100%;

        box-sizing: border-box;

        border: 1px solid #dfe3e8;

        border-radius: 9px;

        padding: 13px 14px;

        font-family: inherit;

        font-size: 14px;

        color: #172b4d;

        background: white;

        outline: none;

    }


    .form-control:focus {

        border-color: #ed2945;

        box-shadow:
            0 0 0 3px rgba(237, 41, 69, 0.10);

    }


    .form-row {

        display: grid;

        grid-template-columns: 1fr 1fr;

        gap: 20px;

    }


    /* =====================================================
   BUTTON
===================================================== */

    .booking-button {

        width: 100%;

        border: none;

        background: #ed2945;

        color: white;

        border-radius: 9px;

        padding: 14px;

        font-family: inherit;

        font-size: 14px;

        font-weight: 700;

        cursor: pointer;

    }


    .booking-button:hover {

        background: #d9233d;

    }


    /* =====================================================
   ALERTS
===================================================== */

    .alert {

        padding: 14px 16px;

        border-radius: 9px;

        margin-bottom: 22px;

        font-size: 14px;

    }


    .alert-success {

        background: #ecfdf3;

        color: #167a45;

        border: 1px solid #b8ebcf;

    }


    .alert-danger {

        background: #fff1f2;

        color: #c52339;

        border: 1px solid #ffc9d0;

    }


    /* =====================================================
   BACK
===================================================== */

    .back-profile {

        display: inline-block;

        margin-top: 20px;

        color: #65758b;

        text-decoration: none;

        font-size: 14px;

        font-weight: 600;

    }


    .back-profile:hover {

        color: #ed2945;

    }


    /* =====================================================
   MOBILE
===================================================== */

    @media (max-width: 700px) {

        .booking-page {

            padding: 30px 15px 50px;

        }

        .booking-header h1 {

            font-size: 28px;

        }

        .booking-card {

            padding: 23px;

        }

        .donor-summary-grid {

            grid-template-columns: 1fr;

        }

        .form-row {

            grid-template-columns: 1fr;

            gap: 0;

        }

    }
</style>


<section class="booking-page">

    <div class="booking-container">


        <!-- HEADER -->

        <div class="booking-header">

            <h1>
                Book a Blood Donation
            </h1>

            <p>
                Choose your preferred donation location,
                date and time.
            </p>

        </div>


        <!-- BOOKING CARD -->

        <div class="booking-card">


            <!-- DONOR SUMMARY -->

            <div class="donor-summary">

                <div class="donor-summary-title">

                    Donor Information

                </div>


                <div class="donor-summary-grid">


                    <div class="summary-item">

                        <span class="summary-label">
                            Name
                        </span>

                        <span class="summary-value">

                            <?php
                            echo htmlspecialchars(
                                $donor["name"]
                            );
                            ?>

                        </span>

                    </div>


                    <div class="summary-item">

                        <span class="summary-label">
                            Blood Type
                        </span>

                        <span class="summary-value">

                            <?php
                            echo htmlspecialchars(
                                $donor["blood_type"]
                            );
                            ?>

                        </span>

                    </div>


                    <div class="summary-item">

                        <span class="summary-label">
                            Contact
                        </span>

                        <span class="summary-value">

                            <?php
                            echo htmlspecialchars(
                                $donor["contact"]
                            );
                            ?>

                        </span>

                    </div>


                </div>

            </div>


            <!-- MESSAGES -->

            <?php if (!empty($success)): ?>

                <div class="alert alert-success">

                    <?php
                    echo htmlspecialchars($success);
                    ?>

                </div>

            <?php endif; ?>


            <?php if (!empty($error)): ?>

                <div class="alert alert-danger">

                    <?php
                    echo htmlspecialchars($error);
                    ?>

                </div>

            <?php endif; ?>


            <!-- FORM -->

            <form
                method="POST"
                action="">


                <!-- LOCATION -->

                <div class="form-group">

                    <label class="form-label">

                        Donation Location

                    </label>


                    <select
                        name="location"
                        class="form-control"
                        required>

                        <option value="">
                            Select donation location
                        </option>

                        <?php foreach ($donation_locations as $loc): ?>

                            <option value="<?php echo htmlspecialchars($loc["name"]); ?>">
                                <?php echo htmlspecialchars($loc["name"]); ?>
                                <?php if (!empty($loc["opening_hours"])): ?>
                                    (<?php echo htmlspecialchars($loc["opening_hours"]); ?>)
                                <?php endif; ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                    <?php if (empty($donation_locations)): ?>
                        <small style="color:#999;">No locations available yet.</small>
                    <?php endif; ?>

                </div>


                <!-- DATE + TIME -->

                <div class="form-row">


                    <div class="form-group">

                        <label class="form-label">

                            Donation Date

                        </label>


                        <input
                            type="date"
                            name="booking_date"
                            class="form-control"
                           min="<?php echo date("Y-m-d"); ?>" 
                            required>

                    </div>


                    <div class="form-group">

                        <label class="form-label">

                            Preferred Time

                        </label>


                        <input
                            type="time"
                            name="booking_time"
                            class="form-control"
                            required>

                    </div>


                </div>


                <!-- SUBMIT -->

                <button
                    type="submit"
                    class="booking-button">

                    Confirm Donation Booking

                </button>


            </form>



            <a href="profile.php"
            class="back-profile"
            >

            ← Back to Donor Profile

            </a>


        </div>


    </div>

</section>


<?php

require "includes/footer.php";

?>