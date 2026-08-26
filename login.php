<?php

session_start();

include "db.php";

$message = "";
$message_type = "";


/* =========================
   LOGIN PROCESS
========================= */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (empty($email) || empty($password)) {

        $message = "Please enter your email and password.";
        $message_type = "danger";

    } else {

        $sql = "SELECT donor_id, name, email, password, blood_type, contact
                FROM donors
                WHERE email = ?";

        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($result) == 1) {

                $donor = mysqli_fetch_assoc($result);

                if (password_verify($password, $donor["password"])) {

                    /* Store donor information in session */

                    $_SESSION["donor_id"] = $donor["donor_id"];
                    $_SESSION["donor_name"] = $donor["name"];
                    $_SESSION["donor_email"] = $donor["email"];
                    $_SESSION["donor_blood_type"] = $donor["blood_type"];
                    $_SESSION["donor_contact"] = $donor["contact"];

                    /* Go to donor dashboard */

                    header("Location: profile.php");
                    exit();

                } else {

                    $message = "Invalid email or password.";
                    $message_type = "danger";

                }

            } else {

                $message = "Invalid email or password.";
                $message_type = "danger";

            }

            mysqli_stmt_close($stmt);

        } else {

            $message = "Something went wrong. Please try again.";
            $message_type = "danger";

        }
    }
}


/* =========================
   HEADER SETTINGS
========================= */

$page_title = "Login | LifeDrop";
$current_page = "";
$hide_auth_buttons = false;


/* =========================
   HEADER
========================= */

require "includes/header.php";

?>


<style>

/* =========================
   LOGIN PAGE
========================= */

.login-page {

    min-height: 75vh;

    display: flex;

    justify-content: center;

    align-items: center;

    padding: 50px 20px;

    background:
        linear-gradient(
            135deg,
            #fff7f8 0%,
            #ffffff 55%,
            #fff1f3 100%
        );

}


/* =========================
   LOGIN CARD
========================= */

.login-card {

    width: 100%;

    max-width: 480px;

    background: #ffffff;

    border-radius: 20px;

    padding: 40px;

    border: 1px solid #f0dfe2;

    box-shadow:
        0 15px 40px rgba(223, 48, 72, 0.10);

}


/* =========================
   HEADER
========================= */

.login-heading {

    text-align: center;

    margin-bottom: 30px;

}


.login-icon {

    width: 65px;

    height: 65px;

    margin: 0 auto 18px;

    border-radius: 50%;

    display: flex;

    justify-content: center;

    align-items: center;

    background: #fff0f2;

    color: #df3048;

    font-size: 28px;

}


.login-heading h1 {

    margin: 0 0 8px;

    font-size: 28px;

    font-weight: 800;

    color: #202124;

}


.login-heading p {

    margin: 0;

    font-size: 14px;

    color: #6b7280;

    line-height: 1.6;

}


/* =========================
   ALERT
========================= */

.login-alert {

    padding: 13px 15px;

    margin-bottom: 20px;

    border-radius: 9px;

    font-size: 14px;

}


.login-alert.danger {

    background: #fff1f2;

    border: 1px solid #fecdd3;

    color: #be123c;

}


/* =========================
   FORM
========================= */

.login-form-group {

    margin-bottom: 20px;

}


.login-form-group label {

    display: block;

    margin-bottom: 8px;

    font-size: 14px;

    font-weight: 600;

    color: #374151;

}


.login-input {

    width: 100%;

    height: 48px;

    padding: 0 14px;

    border: 1px solid #d1d5db;

    border-radius: 9px;

    outline: none;

    font-family: inherit;

    font-size: 14px;

    background: #ffffff;

    transition: 0.2s;

}


.login-input:focus {

    border-color: #df3048;

    box-shadow:
        0 0 0 3px rgba(223, 48, 72, 0.10);

}


/* =========================
   PASSWORD
========================= */

.password-wrapper {

    position: relative;

}


.password-wrapper .login-input {

    padding-right: 55px;

}


.password-toggle {

    position: absolute;

    right: 10px;

    top: 50%;

    transform: translateY(-50%);

    width: 35px;

    height: 35px;

    border: none;

    background: transparent !important;

    cursor: pointer;

    display: flex;

    justify-content: center;

    align-items: center;

}


.password-toggle img {

    width: 22px;

    height: 22px;

    object-fit: contain;

}


/* =========================
   LOGIN BUTTON
========================= */

.login-button {

    width: 100%;

    height: 49px;

    border: none;

    border-radius: 9px;

    background: #df3048;

    color: white;

    font-family: inherit;

    font-size: 15px;

    font-weight: 700;

    cursor: pointer;

    transition: 0.2s;

}


.login-button:hover {

    background: #c9273e;

    transform: translateY(-1px);

}


/* =========================
   REGISTER
========================= */

.register-prompt {

    text-align: center;

    margin-top: 25px;

    padding-top: 22px;

    border-top: 1px solid #eeeeee;

    font-size: 14px;

    color: #16223c;

}


.register-prompt a {

    color: #df3048;

    text-decoration: none;

    font-weight: 700;

}


.register-prompt a:hover {

    text-decoration: underline;

}


/* =========================
   MOBILE
========================= */

@media (max-width: 576px) {

    .login-page {

        padding: 35px 15px;

    }

    .login-card {

        padding: 30px 22px;

        border-radius: 16px;

    }

    .login-heading h1 {

        font-size: 24px;

    }

}

</style>


<!-- =========================
     LOGIN PAGE
========================= -->

<section class="login-page">


    <div class="login-card">


        <!-- HEADER -->

        <div class="login-heading">

            <div class="login-icon">
                🩸
            </div>

            <h1>
                Welcome Back
            </h1>

            <p>
                Login to access your LifeDrop donor profile.
            </p>

        </div>


        <!-- ERROR MESSAGE -->

        <?php if (!empty($message)): ?>

            <div class="login-alert <?php echo $message_type; ?>">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php endif; ?>


        <!-- LOGIN FORM -->

        <form
            method="POST"
            action=""
            autocomplete="on"
        >


            <!-- EMAIL -->

            <div class="login-form-group">

                <label for="email">
                    Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    class="login-input"
                    placeholder="example@email.com"
                    value="<?php echo isset($_POST["email"]) ? htmlspecialchars($_POST["email"]) : ""; ?>"
                    autocomplete="email"
                    required
                >

            </div>


            <!-- PASSWORD -->

            <div class="login-form-group">

                <label for="password">
                    Password
                </label>


                <div class="password-wrapper">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="login-input"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required
                    >


                    <button
                        type="button"
                        class="password-toggle"
                        onclick="togglePassword()"
                        aria-label="Show password"
                    >

                        <img
                            src="images/eye-close.png"
                            id="passwordIcon"
                            alt="Show password"
                        >

                    </button>

                </div>

            </div>


            <!-- LOGIN BUTTON -->

            <button
                type="submit"
                class="login-button"
            >
                Login
            </button>


        </form>


        <!-- REGISTER -->

        <div class="register-prompt">

            Don't have an account?

            <a href="register.php">
                Register as a Donor
            </a>

        </div>


    </div>

</section>


<script>

/* =========================
   SHOW / HIDE PASSWORD
========================= */

function togglePassword() {

    const password = document.getElementById("password");

    const icon = document.getElementById("passwordIcon");


    if (password.type === "password") {

        password.type = "text";

        icon.src = "images/eye-open.png";

        icon.alt = "Hide password";

    } else {

        password.type = "password";

        icon.src = "images/eye-close.png";

        icon.alt = "Show password";

    }

}

</script>


<?php

require "includes/footer.php";

?>