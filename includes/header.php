<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($page_title)) {
    $page_title = "LifeDrop";
}

if (!isset($current_page)) {
    $current_page = "";
}

$is_logged_in = isset($_SESSION["donor_id"]) && !empty($_SESSION["donor_id"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="color-scheme" content="light">

    <title><?php echo htmlspecialchars($page_title); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <?php if (!empty($extra_head)) {
        echo $extra_head;
    } ?>

    <!-- Site stylesheet loaded LAST so it always wins over any extra CSS above (e.g. Bootstrap) -->
    <link rel="stylesheet" href="css/style.css">

</head>


<body>


    <header class="navbar">

        <div class="navbar-container">


            <!-- LifeDrop Logo -->

            <a href="index.php" class="logo">

                Life<span>Drop</span>

            </a>



            <!-- Navigation -->

            <nav class="nav-links">

                <a
                    href="index.php"
                    class="<?php echo ($current_page == 'home') ? 'active' : ''; ?>">
                    Home
                </a>


                <a
                    href="about.php"
                    class="<?php echo ($current_page == 'about') ? 'active' : ''; ?>">
                    About
                </a>


                <a
                    href="booking.php"
                    class="<?php echo ($current_page == 'booking') ? 'active' : ''; ?>">
                    Book Donation
                </a>


                <a href="profile.php">
                    Profile
                </a>


                <a href="locations.php">
                    Locations
                </a>

            </nav>



            <!-- Right Navigation -->

            <?php if ($is_logged_in): ?>

                <div class="nav-actions">

                    <a href="profile.php" class="donor-greeting">
                        Hi, <?php echo htmlspecialchars($_SESSION["donor_name"]); ?>
                    </a>

                    <a href="logout.php" class="register-button">
                        Logout
                    </a>

                </div>

            <?php else: ?>

                <div class="nav-actions">

                    <a href="login.php" class="login-link">
                        Login
                    </a>

                    <a href="register.php" class="register-button">
                        Register as a Donor
                    </a>

                </div>

            <?php endif; ?>

        </div>

    </header>


    <main>