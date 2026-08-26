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


$donor_id = $_SESSION["donor_id"];


/* =====================================================
   GET DONOR DATA
===================================================== */

$sql = "SELECT donor_id, name, email, blood_type, contact, last_donation_date
        FROM donors
        WHERE donor_id = ?";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {

    die("Database error.");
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
   DONOR INFORMATION
===================================================== */

$name = $donor["name"];
$email = $donor["email"];
$blood_type = $donor["blood_type"];
$contact = $donor["contact"];
$last_donation = $donor["last_donation_date"];


/* =====================================================
   DONATION ELIGIBILITY
===================================================== */

$can_donate = true;

$next_eligible_date = null;

if (!empty($last_donation)) {

    $next_eligible_date = date(
        "Y-m-d",
        strtotime($last_donation . " +3 months")
    );

    if (date("Y-m-d") < $next_eligible_date) {

        $can_donate = false;
    }
}


/* =====================================================
   BOOKING HISTORY
===================================================== */

$history_sql = "SELECT location, booking_date, booking_time
                 FROM bookings
                 WHERE donor_id = ?
                 ORDER BY booking_date DESC, booking_time DESC";

$history_stmt = mysqli_prepare($conn, $history_sql);

$booking_history = [];

if ($history_stmt) {

    mysqli_stmt_bind_param($history_stmt, "i", $donor_id);

    mysqli_stmt_execute($history_stmt);

    $history_result = mysqli_stmt_get_result($history_stmt);

    while ($row = mysqli_fetch_assoc($history_result)) {

        $booking_history[] = $row;
    }

    mysqli_stmt_close($history_stmt);
}


/* =====================================================
   PAGE SETTINGS
===================================================== */

$page_title = "Donor Dashboard | LifeDrop";

$current_page = "profile";

$hide_auth_buttons = false;


/* =====================================================
   HEADER
===================================================== */

require "includes/header.php";

?>


<style>
    /* =====================================================
   PROFILE PAGE
===================================================== */

    .profile-page {

        background: #f5f7fb;

        min-height: 100vh;

        padding: 45px 20px 70px;

    }


    .profile-container {

        max-width: 1180px;

        margin: auto;

    }


    .profile-intro {

        margin-bottom: 30px;

    }


    .profile-intro h1 {

        font-size: 34px;

        font-weight: 800;

        color: #172b4d;

        margin: 0 0 8px;

    }


    .profile-intro p {

        margin: 0;

        color: #65758b;

        font-size: 15px;

    }


    /* =====================================================
   READY BANNER
===================================================== */

    .ready-banner {

        background: #effdf5;

        border: 1px solid #a7ebc5;

        border-radius: 18px;

        min-height: 110px;

        padding: 20px 28px;

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 20px;

        margin-bottom: 35px;

    }


    .ready-left {

        display: flex;

        align-items: center;

        gap: 18px;

    }


    .blood-drop {

        width: 55px;

        height: 55px;

        background: white;

        border-radius: 50%;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 28px;

        flex-shrink: 0;

    }


    .ready-text h3 {

        margin: 0 0 5px;

        color: #172b4d;

        font-size: 19px;

        font-weight: 800;

    }


    .ready-text p {

        margin: 0;

        color: #53677d;

        font-size: 14px;

    }


    .ready-button {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        background: #ed2945;

        color: white;

        text-decoration: none;

        padding: 14px 25px;

        border-radius: 10px;

        font-size: 14px;

        font-weight: 700;

        white-space: nowrap;

    }


    .ready-button:hover {

        background: #d9233d;

        color: white;

    }


    /* =====================================================
   STAT CARDS
===================================================== */

    .stats-grid {

        display: grid;

        grid-template-columns: repeat(3, 1fr);

        gap: 24px;

        margin-bottom: 38px;

    }


    .stat-card {

        background: white;

        border: 1px solid #e8ebf0;

        border-radius: 18px;

        padding: 28px 30px;

        min-height: 135px;

        box-shadow:
            0 6px 20px rgba(23, 43, 77, 0.05);

    }


    .stat-label {

        display: block;

        color: #65758b;

        font-size: 14px;

        margin-bottom: 17px;

    }


    .stat-value {

        color: #172b4d;

        font-size: 30px;

        font-weight: 800;

    }


    .stat-value.blood {

        color: #ed2945;

    }


    /* =====================================================
   MAIN GRID
===================================================== */

    .main-grid {

        display: grid;

        grid-template-columns: 1fr 1fr;

        gap: 30px;

    }


    .dashboard-card {

        background: white;

        border: 1px solid #e8ebf0;

        border-radius: 18px;

        padding: 32px;

        box-shadow:
            0 6px 20px rgba(23, 43, 77, 0.05);

    }


    .dashboard-card h2 {

        margin: 0 0 25px;

        color: #172b4d;

        font-size: 23px;

        font-weight: 800;

    }


    /* =====================================================
   PROFILE INFO
===================================================== */

    .info-row {

        display: flex;

        align-items: center;

        justify-content: space-between;

        padding: 17px 0;

        border-bottom: 1px solid #e9edf2;

        gap: 20px;

    }


    .info-row:last-child {

        border-bottom: none;

    }


    .info-label {

        color: #65758b;

        font-size: 14px;

    }


    .info-value {

        color: #172b4d;

        font-size: 14px;

        font-weight: 700;

        text-align: right;

        word-break: break-word;

    }


    .blood-badge {

        color: #ed2945;

        font-weight: 800;

    }


    /* =====================================================
   BUTTONS
===================================================== */

    .profile-buttons {

        display: grid;

        grid-template-columns: 1fr 1fr;

        gap: 14px;

        margin-top: 25px;

    }


    .btn-primary-red {

        display: flex;

        align-items: center;

        justify-content: center;

        min-height: 50px;

        background: #ed2945;

        color: white;

        text-decoration: none;

        border-radius: 9px;

        font-size: 14px;

        font-weight: 700;

    }


    .btn-primary-red:hover {

        background: #d9233d;

        color: white;

    }


    .btn-secondary {

        display: flex;

        align-items: center;

        justify-content: center;

        min-height: 50px;

        background: #f1f3f5;

        color: #172b4d;

        text-decoration: none;

        border-radius: 9px;

        font-size: 14px;

        font-weight: 700;

    }


    /* =====================================================
   REMINDER
===================================================== */

    .blood-type-display {

        display: flex;

        align-items: center;

        gap: 20px;

        margin-bottom: 30px;

    }


    .big-blood {

        width: 98px;

        height: 98px;

        border-radius: 50%;

        background: #fff0f2;

        display: flex;

        align-items: center;

        justify-content: center;

        color: #ed2945;

        font-size: 31px;

        font-weight: 800;

        flex-shrink: 0;

    }


    .blood-text h3 {

        margin: 0 0 5px;

        font-size: 20px;

        font-weight: 800;

        color: #172b4d;

    }


    .blood-text p {

        margin: 0;

        color: #65758b;

        font-size: 13px;

    }


    .reminder-box {

        background: #f8fafc;

        border-radius: 13px;

        padding: 20px;

        margin-bottom: 18px;

    }


    .reminder-box.red {

        background: #fff4f5;

    }


    .reminder-label {

        display: block;

        color: #65758b;

        font-size: 12px;

        text-transform: uppercase;

        margin-bottom: 6px;

    }


    .reminder-value {

        display: block;

        color: #172b4d;

        font-size: 20px;

        font-weight: 800;

    }


    .reminder-box.red .reminder-value {

        color: #ed2945;

    }


    .reminder-message {

        display: flex;

        gap: 13px;

        padding: 20px;

        margin-top: 25px;

        background: #f7f9fb;

        border-left: 5px solid #ed2945;

        border-radius: 10px;

    }


    .reminder-icon {

        font-size: 20px;

    }


    .reminder-message strong {

        display: block;

        color: #172b4d;

        font-size: 14px;

        margin-bottom: 5px;

    }


    .reminder-message p {

        margin: 0;

        color: #65758b;

        font-size: 13px;

        line-height: 1.6;

    }




    /* =====================================================
   MOBILE
===================================================== */

    @media (max-width: 900px) {

        .stats-grid {

            grid-template-columns: 1fr;

        }

        .main-grid {

            grid-template-columns: 1fr;

        }

    }


    @media (max-width: 650px) {

        .profile-page {

            padding: 30px 15px 50px;

        }

        .profile-intro h1 {

            font-size: 27px;

        }

        .ready-banner {

            flex-direction: column;

            align-items: flex-start;

            padding: 22px;

        }

        .ready-button {

            width: 100%;

        }

        .dashboard-card {

            padding: 23px;

        }

        .profile-buttons {

            grid-template-columns: 1fr;

        }

        .info-row {

            align-items: flex-start;

            flex-direction: column;

            gap: 5px;

        }

        .info-value {

            text-align: left;

        }

    }
</style>


<section class="profile-page">

    <div class="profile-container">


        <!-- PAGE INTRO -->

        <div class="profile-intro">

            <h1>
                Donor Dashboard
            </h1>

            <p>
                Manage your donor profile
                and keep track of your donation journey.
            </p>

        </div>


        <!-- READY TO DONATE -->

        <div class="ready-banner">

            <div class="ready-left">

                <div class="blood-drop">
                    🩸
                </div>

                <div class="ready-text">

                    <?php if ($can_donate): ?>

                        <h3>
                            Ready to donate
                        </h3>

                        <p>

                            <?php if (empty($last_donation)): ?>

                                You have not recorded a previous donation.

                            <?php else: ?>

                                You are currently eligible
                                to donate blood.

                            <?php endif; ?>

                        </p>

                    <?php else: ?>

                        <h3>
                            Not ready to donate yet
                        </h3>

                        <p>
                            Please wait until your next
                            eligible donation date.
                        </p>

                    <?php endif; ?>

                </div>

            </div>


            <?php if ($can_donate): ?>


               <a  href="booking.php"
                class="ready-button"
                >
                Book a Donation
                </a>

            <?php endif; ?>

        </div>


        <!-- STAT CARDS -->

        <div class="stats-grid">


            <div class="stat-card">

                <span class="stat-label">
                    Blood Type
                </span>

                <div class="stat-value blood">

                    <?php echo htmlspecialchars($blood_type); ?>

                </div>

            </div>


            <div class="stat-card">

                <span class="stat-label">
                    Last Donation
                </span>

                <div class="stat-value">

                    <?php if (!empty($last_donation)): ?>

                        <?php
                        echo date(
                            "d M Y",
                            strtotime($last_donation)
                        );
                        ?>

                    <?php else: ?>

                        Not recorded

                    <?php endif; ?>

                </div>

            </div>


            <div class="stat-card">

                <span class="stat-label">
                    Next Eligible Date
                </span>

                <div class="stat-value">

                    <?php if (empty($last_donation)): ?>

                        Ready

                    <?php elseif ($can_donate): ?>

                        Ready

                    <?php else: ?>

                        <?php
                        echo date(
                            "d M Y",
                            strtotime($next_eligible_date)
                        );
                        ?>

                    <?php endif; ?>

                </div>

            </div>


        </div>


        <!-- MAIN GRID -->

        <div class="main-grid">


            <!-- DONOR PROFILE -->

            <div class="dashboard-card">

                <h2>
                    Donor Profile
                </h2>


                <div class="info-row">

                    <span class="info-label">
                        Full Name
                    </span>

                    <span class="info-value">

                        <?php
                        echo htmlspecialchars($name);
                        ?>

                    </span>

                </div>


                <div class="info-row">

                    <span class="info-label">
                        Email
                    </span>

                    <span class="info-value">

                        <?php
                        echo htmlspecialchars($email);
                        ?>

                    </span>

                </div>


                <div class="info-row">

                    <span class="info-label">
                        Contact Number
                    </span>

                    <span class="info-value">

                        <?php
                        echo htmlspecialchars($contact);
                        ?>

                    </span>

                </div>


                <div class="info-row">

                    <span class="info-label">
                        Blood Type
                    </span>

                    <span class="info-value blood-badge">

                        <?php
                        echo htmlspecialchars($blood_type);
                        ?>

                    </span>

                </div>


                <div class="profile-buttons">


                   <a href="booking.php"
                    class="btn-primary-red"
                    >
                    Book Donation
                    </a>



                   <a href="locations.php"
                    class="btn-secondary"
                    >
                    Find Location
                    </a>

                </div>


            </div>


            <!-- DONATION REMINDER -->

            <div class="dashboard-card">

                <h2>
                    Donation Reminder
                </h2>


                <div class="blood-type-display">

                    <div class="big-blood">

                        <?php
                        echo htmlspecialchars($blood_type);
                        ?>

                    </div>


                    <div class="blood-text">

                        <h3>
                            Your Blood Type
                        </h3>

                        <p>
                            Keep your donor information
                            up to date.
                        </p>

                    </div>

                </div>


                <div class="reminder-box">

                    <span class="reminder-label">
                        Last Donation
                    </span>

                    <span class="reminder-value">

                        <?php if (!empty($last_donation)): ?>

                            <?php
                            echo date(
                                "d M Y",
                                strtotime($last_donation)
                            );
                            ?>

                        <?php else: ?>

                            No donation recorded

                        <?php endif; ?>

                    </span>

                </div>


                <div class="reminder-box red">

                    <span class="reminder-label">
                        Next Eligible Date
                    </span>

                    <span class="reminder-value">

                        <?php if (empty($last_donation)): ?>

                            You can donate anytime

                        <?php elseif ($can_donate): ?>

                            You can donate anytime

                        <?php else: ?>

                            <?php
                            echo date(
                                "d M Y",
                                strtotime($next_eligible_date)
                            );
                            ?>

                        <?php endif; ?>

                    </span>

                </div>


                <div class="reminder-message">

                    <div class="reminder-icon">
                        💡
                    </div>

                    <div>

                        <strong>
                            Donation Reminder
                        </strong>

                        <?php if ($can_donate): ?>

                            <p>
                                You are currently eligible
                                to donate blood.
                                Every donation can help
                                save lives.
                            </p>

                        <?php else: ?>

                            <p>
                                Remember to come back after
                                your eligibility date.
                                Your donation can help
                                someone in need.
                            </p>

                        <?php endif; ?>

                    </div>

                </div>


            </div>


        </div>


        <!-- BOOKING HISTORY -->

        <div class="dashboard-card" style="margin-top: 25px;">

            <h2>
                Booking History
            </h2>

            <?php if (empty($booking_history)): ?>

                <p style="color: #65758b; font-size: 14px;">
                    You have no booking history yet.
                    <a href="booking.php" style="color: #df3048; font-weight: 700;">Book a donation</a>
                    to get started.
                </p>

            <?php else: ?>

                <div style="overflow-x: auto;">

                    <table style="width: 100%; border-collapse: collapse; font-size: 14px;">

                        <thead>
                            <tr style="text-align: left; border-bottom: 2px solid #eee;">
                                <th style="padding: 10px 8px; color: #65758b;">Location</th>
                                <th style="padding: 10px 8px; color: #65758b;">Date</th>
                                <th style="padding: 10px 8px; color: #65758b;">Time</th>
                                <th style="padding: 10px 8px; color: #65758b;">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($booking_history as $booking): ?>

                                <?php
                                $is_past = $booking["booking_date"] < date("Y-m-d");
                                ?>

                                <tr style="border-bottom: 1px solid #f0f0f0;">

                                    <td style="padding: 10px 8px; color: #172b4d; font-weight: 600;">
                                        <?php echo htmlspecialchars($booking["location"]); ?>
                                    </td>

                                    <td style="padding: 10px 8px;">
                                        <?php echo date("d M Y", strtotime($booking["booking_date"])); ?>
                                    </td>

                                    <td style="padding: 10px 8px;">
                                        <?php echo date("g:i A", strtotime($booking["booking_time"])); ?>
                                    </td>

                                    <td style="padding: 10px 8px;">
                                        <?php if ($is_past): ?>
                                            <span style="background:#ecfdf3; color:#167a45; padding:4px 10px; border-radius:20px; font-weight:600; font-size:12px;">Completed</span>
                                        <?php else: ?>
                                            <span style="background:#fff4f5; color:#ed2945; padding:4px 10px; border-radius:20px; font-weight:600; font-size:12px;">Upcoming</span>
                                        <?php endif; ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>
                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>


    </div>

</section>


<?php

require "includes/footer.php";

?>