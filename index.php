<?php

$page_title = "LifeDrop | Blood Donation";
$current_page = "home";

require "includes/header.php";


// Homepage feature data

$features = [

    [
        "number" => "01",
        "title" => "Easy Booking",
        "description" => "Choose a convenient date and donation centre without complicated steps.",
        "link" => "booking.php",
        "link_text" => "Book now →"
    ],

    [
        "number" => "02",
        "title" => "Find Donation Centres",
        "description" => "View available hospitals and blood donation centres with their details.",
        "link" => "locations.php",
        "link_text" => "Explore locations →"
    ],

    [
        "number" => "03",
        "title" => "Track Your Journey",
        "description" => "Keep your donor profile and donation information organised in one place.",
        "link" => "profile.php",
        "link_text" => "View profile →"
    ]

];


// Blood type data

$blood_types = [

    [
        "type" => "A+",
        "description" => "Common"
    ],

    [
        "type" => "A−",
        "description" => "Important"
    ],

    [
        "type" => "B+",
        "description" => "Needed"
    ],

    [
        "type" => "B−",
        "description" => "Rare"
    ],

    [
        "type" => "AB+",
        "description" => "Universal recipient"
    ],

    [
        "type" => "AB−",
        "description" => "Rare"
    ],

    [
        "type" => "O+",
        "description" => "Common"
    ],

    [
        "type" => "O−",
        "description" => "Universal donor"
    ]

];

?>



<!-- =====================================================
     HERO SECTION
===================================================== -->

<section class="hero">

    <div class="hero-container">


        <div class="hero-content">

            <div class="hero-label">

                <span class="label-dot"></span>

                EVERY DONATION MATTERS

            </div>


            <h1>

                Give Blood.<br>

                <span>Save Lives.</span>

            </h1>


            <p>

                Your simple act of kindness can give someone
                another chance at life. Find a donation centre,
                book your appointment and become a lifesaver
                with LifeDrop.

            </p>


            <div class="hero-buttons">

                <a href="booking.php" class="btn-primary">

                    Book a Donation

                    <span>→</span>

                </a>


                <a href="locations.php" class="btn-secondary">

                    Find a Centre

                </a>

            </div>


            <div class="hero-trust">

                <div class="trust-icons">

                    <span>♥</span>

                    <span>+</span>

                    <span>♥</span>

                </div>


                <div class="trust-text">

                    <strong>
                        Every drop counts
                    </strong>

                    <small>
                        One donation can help save up to 3 lives.
                    </small>

                </div>

            </div>

        </div>



        <!-- HERO VISUAL -->

        <div class="hero-visual">


            <div class="circle circle-large"></div>

            <div class="circle circle-small"></div>



            <div class="donation-card">


                <div class="card-header">

                    <div class="card-brand">

                        <div class="card-logo">
                            +
                        </div>

                        <strong>
                            LifeDrop
                        </strong>

                    </div>


                    <span class="live-status">
                        ● LIVE
                    </span>

                </div>



                <div class="blood-drop">

                    <div class="drop-shine"></div>

                </div>



                <div class="card-content">

                    <small>
                        YOUR DONATION
                    </small>


                    <h3>
                        Can make a difference
                    </h3>


                    <div class="progress-bar">

                        <span></span>

                    </div>


                    <p>
                        Ready to become a lifesaver?
                    </p>

                </div>

            </div>



            <div class="floating-card floating-top">

                <div class="floating-icon">
                    ✓
                </div>


                <div>

                    <strong>
                        Safe & Simple
                    </strong>

                    <small>
                        Easy booking process
                    </small>

                </div>

            </div>



            <div class="floating-card floating-bottom">

                <div class="floating-icon">
                    ♥
                </div>


                <div>

                    <strong>
                        3 Lives
                    </strong>

                    <small>
                        Potentially helped
                    </small>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =====================================================
     STATISTICS
===================================================== -->

<section class="stats-section">

    <div class="stats-container">


        <div class="stat-item">

            <strong>
                01
            </strong>

            <span>
                Register as a donor
            </span>

        </div>


        <div class="stat-item">

            <strong>
                02
            </strong>

            <span>
                Book your appointment
            </span>

        </div>


        <div class="stat-item">

            <strong>
                03
            </strong>

            <span>
                Donate & save lives
            </span>

        </div>


        <div class="stat-highlight">

            <strong>
                1 Donation
            </strong>

            <span>
                Can help up to 3 people
            </span>

        </div>

    </div>

</section>



<!-- =====================================================
     WHY LIFEDROP
===================================================== -->

<section class="features-section">


    <div class="section-heading">

        <span>
            WHY LIFEDROP?
        </span>


        <h2>

            Make blood donation
            <strong>easier.</strong>

        </h2>


        <p>

            Everything you need to plan your next blood
            donation in one simple platform.

        </p>

    </div>



    <div class="features-container">


        <?php foreach ($features as $index => $feature): ?>

            <div
                class="feature-card <?php echo ($index == 1) ? 'featured' : ''; ?>"
            >


                <div class="feature-number">

                    <?php echo $feature["number"]; ?>

                </div>


                <h3>

                    <?php echo htmlspecialchars($feature["title"]); ?>

                </h3>


                <p>

                    <?php echo htmlspecialchars($feature["description"]); ?>

                </p>


                <a href="<?php echo $feature["link"]; ?>">

                    <?php echo $feature["link_text"]; ?>

                </a>

            </div>

        <?php endforeach; ?>


    </div>

</section>



<!-- =====================================================
     BLOOD TYPES
===================================================== -->

<section class="blood-section">

    <div class="blood-container">


        <div class="blood-content">

            <span>
                KNOW YOUR BLOOD TYPE
            </span>


            <h2>

                Every blood type
                has a <strong>role.</strong>

            </h2>


            <p>

                Blood is always needed. Whether your type
                is common or rare, your donation can be
                valuable to someone who needs it.

            </p>


            <a href="about.php" class="blood-button">

                Learn More →

            </a>

        </div>



        <div class="blood-types">


            <?php foreach ($blood_types as $blood): ?>

                <div class="blood-type">

                    <strong>

                        <?php echo htmlspecialchars($blood["type"]); ?>

                    </strong>


                    <span>

                        <?php echo htmlspecialchars($blood["description"]); ?>

                    </span>

                </div>

            <?php endforeach; ?>


        </div>

    </div>

</section>



<!-- =====================================================
     CTA
===================================================== -->

<section class="cta-section">

    <div class="cta-container">


        <div>

            <span>
                BE A LIFESAVER
            </span>


            <h2>

                Your next donation could be
                someone's <strong>lifeline.</strong>

            </h2>

        </div>


        <a href="booking.php" class="btn-primary">

            Book Your Donation →

        </a>

    </div>

</section>



<?php

require "includes/footer.php";

?>