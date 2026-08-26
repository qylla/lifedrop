<?php

$page_title = "LifeDrop | About";
$current_page = "about";

require "includes/header.php";


// Donation process data

$process_steps = [

    [
        "number" => "01",
        "icon" => "👤",
        "title" => "Create an account",
        "description" => "Register your donor information and create your LifeDrop account."
    ],

    [
        "number" => "02",
        "icon" => "📍",
        "title" => "Choose a centre",
        "description" => "Find a suitable blood donation centre based on the available locations."
    ],

    [
        "number" => "03",
        "icon" => "📅",
        "title" => "Book your visit",
        "description" => "Select your preferred date and submit your donation booking."
    ],

    [
        "number" => "04",
        "icon" => "♥",
        "title" => "Donate blood",
        "description" => "Visit the centre, complete the screening and donate blood safely."
    ]

];


// Eligibility data

$eligibility = [

    [
        "title" => "Age",
        "description" => "Donors should meet the age requirement set by the relevant blood donation centre."
    ],

    [
        "title" => "Health",
        "description" => "Donors should be in suitable general health and pass the screening process."
    ],

    [
        "title" => "Weight",
        "description" => "Minimum weight requirements may apply according to the centre's guidelines."
    ],

    [
        "title" => "Medical Screening",
        "description" => "Medical staff will assess your eligibility before the donation takes place."
    ]

];


// Blood type data

$blood_types = [

    [
        "type" => "A+",
        "description" => "Common blood type"
    ],

    [
        "type" => "A−",
        "description" => "Less common"
    ],

    [
        "type" => "B+",
        "description" => "Common blood type"
    ],

    [
        "type" => "B−",
        "description" => "Less common"
    ],

    [
        "type" => "AB+",
        "description" => "Universal recipient"
    ],

    [
        "type" => "AB−",
        "description" => "Rare blood type"
    ],

    [
        "type" => "O+",
        "description" => "Common blood type"
    ],

    [
        "type" => "O−",
        "description" => "Universal donor"
    ]

];

?>



<!-- =====================================================
     ABOUT HERO
===================================================== -->

<section class="about-hero">

    <div class="about-hero-container">


        <div class="about-hero-content">

            <span class="about-label">
                ABOUT LIFEDROP
            </span>


            <h1>

                Small act.
                <br>

                <span>Big impact.</span>

            </h1>


            <p>

                LifeDrop is a blood donation platform designed
                to make the donation journey easier, clearer
                and more accessible for everyone.

            </p>

        </div>



        <div class="about-hero-card">

            <div class="about-card-icon">
                ♥
            </div>


            <h3>

                Be someone's reason
                to keep going.

            </h3>


            <p>

                Every blood donation has the potential
                to make a meaningful difference.

            </p>


            <div class="about-card-line"></div>


            <span>

                ONE DROP CAN MAKE A DIFFERENCE

            </span>

        </div>

    </div>

</section>



<!-- =====================================================
     OUR PURPOSE
===================================================== -->

<section class="about-purpose">

    <div class="about-purpose-container">


        <div class="purpose-title">

            <span>
                OUR PURPOSE
            </span>


            <h2>

                Making the donation
                journey <strong>simple.</strong>

            </h2>

        </div>



        <div class="purpose-text">

            <p>

                LifeDrop is a blood donation platform that
                connects donors with blood donation centres.
                The platform helps users discover suitable
                locations, arrange donation appointments and
                manage their donor information.

            </p>


            <p>

                Our goal is simple: reduce the difficulties
                involved in arranging a blood donation so
                that more people can take part in this
                life-saving act.

            </p>



            <div class="purpose-highlight">

                <div class="purpose-icon">
                    +
                </div>


                <div>

                    <strong>
                        Every donor matters
                    </strong>


                    <small>
                        Your contribution can help someone in need.
                    </small>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- =====================================================
     HOW IT WORKS
===================================================== -->

<section class="process-section">


    <div class="section-heading">

        <span>
            HOW IT WORKS
        </span>


        <h2>

            Donation in
            <strong>4 simple steps.</strong>

        </h2>


        <p>

            From registration to donation, LifeDrop
            helps make the process easier to understand.

        </p>

    </div>



    <div class="process-container">


        <?php foreach ($process_steps as $step): ?>

            <div class="process-card">


                <div class="process-number">

                    <?php echo $step["number"]; ?>

                </div>


                <div class="process-icon">

                    <?php echo $step["icon"]; ?>

                </div>


                <h3>

                    <?php echo htmlspecialchars($step["title"]); ?>

                </h3>


                <p>

                    <?php echo htmlspecialchars($step["description"]); ?>

                </p>

            </div>

        <?php endforeach; ?>


    </div>

</section>



<!-- =====================================================
     ELIGIBILITY
===================================================== -->

<section class="eligibility-section">


    <div class="section-heading">

        <span>
            BEFORE YOU DONATE
        </span>


        <h2>

            Basic eligibility
            <strong>guide.</strong>

        </h2>


        <p>

            Requirements may vary depending on the
            blood donation centre and medical guidelines.

        </p>

    </div>



    <div class="eligibility-container">


        <?php foreach ($eligibility as $item): ?>

            <div class="eligibility-card">


                <div class="eligibility-icon">
                    ✓
                </div>


                <div>

                    <h3>

                        <?php echo htmlspecialchars($item["title"]); ?>

                    </h3>


                    <p>

                        <?php echo htmlspecialchars($item["description"]); ?>

                    </p>

                </div>

            </div>

        <?php endforeach; ?>


    </div>


    <p class="eligibility-note">

        * Always follow the latest instructions and
        medical advice provided by the donation centre.

    </p>

</section>



<!-- =====================================================
     BLOOD TYPES
===================================================== -->

<section class="about-blood-section">

    <div class="about-blood-container">


        <div class="about-blood-heading">

            <span>
                BLOOD TYPES
            </span>


            <h2>

                Know your
                <strong>blood type.</strong>

            </h2>


            <p>

                Different blood types play different roles
                in blood transfusion. Every type is important.

            </p>

        </div>



        <div class="about-blood-grid">


            <?php foreach ($blood_types as $blood): ?>

                <div class="about-blood-card">

                    <strong>

                        <?php echo htmlspecialchars($blood["type"]); ?>

                    </strong>


                    <p>

                        <?php echo htmlspecialchars($blood["description"]); ?>

                    </p>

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

                Ready to make your
                <strong>drop count?</strong>

            </h2>

        </div>


        <a href="booking.php" class="btn-primary">

            Book a Donation →

        </a>

    </div>

</section>



<?php

require "includes/footer.php";

?>