<?php

// Start the session so we can check if the donor is logged in
session_start();

// Connect to the database (this file has the $conn variable)
include "db.php";


/* =====================================================
   LOGIN CHECK
===================================================== */

// If there is no donor_id saved in the session, it means
// the user has not logged in yet, so send them to login page
if (!isset($_SESSION["donor_id"]) || empty($_SESSION["donor_id"])) {

    header("Location: login.php");
    exit();
}


/* =====================================================
   VARIABLES
===================================================== */

// These will hold messages to show the user later
$success = "";
$error = "";

// Get the logged-in donor's ID from the session
$donor_id = $_SESSION["donor_id"];


/* =====================================================
   GET DONOR INFORMATION
===================================================== */

// Prepare a query to get this donor's details
// We use "?" placeholder instead of putting $donor_id directly
// into the SQL string -- this protects us from SQL injection
$sql = "SELECT donor_id, name, email, blood_type, contact
        FROM donors
        WHERE donor_id = ?";

$stmt = mysqli_prepare($conn, $sql);

// If the query failed to prepare, stop the script and show error
if (!$stmt) {

    die("Database error: " . mysqli_error($conn));
}

// "i" means we are binding an integer (donor_id is a number)
mysqli_stmt_bind_param($stmt, "i", $donor_id);

// Run the query
mysqli_stmt_execute($stmt);

// Get the result and turn it into an array we can use
$result = mysqli_stmt_get_result($stmt);

$donor = mysqli_fetch_assoc($result);

// Close the statement, we don't need it anymore
mysqli_stmt_close($stmt);


/* =====================================================
   DONOR NOT FOUND
===================================================== */

// If for some reason no donor was found (maybe account deleted),
// clear the session completely and send back to login
if (!$donor) {

    $_SESSION = [];

    session_destroy();

    header("Location: login.php");
    exit();
}


/* =====================================================
   GET DONATION LOCATIONS
===================================================== */

// Get all donation locations to show in the dropdown list
$locations_result = mysqli_query($conn, "SELECT name, opening_hours FROM locations ORDER BY name ASC");

$donation_locations = [];

// Loop through each row and store it in the array
if ($locations_result) {

    while ($loc_row = mysqli_fetch_assoc($locations_result)) {

        $donation_locations[] = $loc_row;
    }
}


/* =====================================================
   BOOKING SUBMISSION
===================================================== */

// This part only runs when the user submits the form (POST request)
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get the values from the form, and remove extra spaces
    // If not set, use empty string "" instead (avoids PHP warning)
    $location = trim($_POST["location"] ?? "");
    $booking_date = trim($_POST["booking_date"] ?? "");
    $booking_time = trim($_POST["booking_time"] ?? "");

    // Check 1: make sure nothing is empty
    if (
        empty($location) ||
        empty($booking_date) ||
        empty($booking_date) ||
        empty($booking_time)
    ) {

        $error = "Please fill in all booking details.";

    // Check 2: booking date cannot be before today
    } elseif ($booking_date < date("Y-m-d")) {

        $error = "Booking date cannot be earlier than today.";

    } else {

        /*
         * IMPORTANT:
         * Before inserting, we check if the "bookings" table
         * actually exists in the database. This avoids a fatal
         * error if the table hasn't been created yet.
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
               (A donor must wait at least 90 days between donations)
            ===================================================== */

            // Assume booking is allowed unless we find a reason to block it
            $canBook = true;

            // Get this donor's most recent booking date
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

                // If a previous booking exists, calculate the day gap
                if ($last_row = mysqli_fetch_assoc($gap_result)) {

                    $last_date = new DateTime($last_row["booking_date"]);
                    $new_date = new DateTime($booking_date);

                    // diff()->days gives number of days between 2 dates
                    $interval = abs($new_date->diff($last_date)->days);

                    // If less than 90 days, block the booking
                    if ($interval < 90) {

                        $canBook = false;

                        $days_left = 90 - $interval;

                        $error = "You need to wait $days_left more day(s) from your last booking before you can donate again.";
                    }
                }

                mysqli_stmt_close($gap_stmt);
            }

            // Only insert the new booking if all checks passed
            if ($canBook) {

                $sql = "INSERT INTO bookings
                        (donor_id, location, booking_date, booking_time)
                        VALUES (?, ?, ?, ?)";

                $stmt = mysqli_prepare($conn, $sql);

                if ($stmt) {

                    // "isss" = 1 integer (donor_id) + 3 strings (location, date, time)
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
   (these variables are used by header.php, e.g. for <title>
   and highlighting the active nav menu item)
===================================================== */

$page_title = "Book a Donation | LifeDrop";

$current_page = "booking";

$hide_auth_buttons = false;


/* =====================================================
   HEADER
   (shared navbar/header code lives in another file)
===================================================== */

require "includes/header.php";

?>

<style>
    /* All the CSS below is just for styling the page.
       It does not affect how the booking logic works. */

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


            <!-- DONOR SUMMARY: shows the logged-in donor's basic info -->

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
                            // htmlspecialchars() converts special characters
                            // (like < > &) into safe text, so a donor can't
                            // inject HTML/JavaScript through their name (XSS attack)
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


            <!-- MESSAGES: only show if $success or $error has text in it -->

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


            <!-- FORM: sends data back to this same page (action="") -->

            <form
                method="POST"
                action="">


                <!-- LOCATION DROPDOWN -->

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


                <!-- DATE + TIME INPUTS -->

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
                            <!-- min="today" stops the user from picking a past
                                 date directly in the calendar picker.
                                 (We still double-check this in PHP above,
                                 because users can bypass HTML restrictions.) -->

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


                <!-- SUBMIT BUTTON -->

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
