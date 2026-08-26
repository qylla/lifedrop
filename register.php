<?php

session_start();

include "db.php";

$message = "";
$message_type = "";


/* =========================
   REGISTER PROCESS
========================= */

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];
    $blood_type = $_POST["blood_type"];
    $contact = trim($_POST["contact"]);


    if (
        empty($name) ||
        empty($email) ||
        empty($password) ||
        empty($confirm_password) ||
        empty($blood_type) ||
        empty($contact)
    ) {

        $message = "Please fill in all fields.";
        $message_type = "danger";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $message_type = "danger";
    } elseif ($password !== $confirm_password) {

        $message = "Passwords do not match.";
        $message_type = "danger";
    } elseif (strlen($password) < 8) {

        $message = "Password must be at least 8 characters.";
        $message_type = "danger";
    } elseif (!preg_match('/[A-Z]/', $password)) {

        $message = "Password must contain at least one uppercase letter.";
        $message_type = "danger";
    } elseif (!preg_match('/[a-z]/', $password)) {

        $message = "Password must contain at least one lowercase letter.";
        $message_type = "danger";
    } elseif (!preg_match('/[0-9]/', $password)) {

        $message = "Password must contain at least one number.";
        $message_type = "danger";
    } elseif (!preg_match('/[\W_]/', $password)) {

        $message = "Password must contain at least one special character.";
        $message_type = "danger";
    } else {

        /* Check email */

        $check_email = "SELECT donor_id
                        FROM donors
                        WHERE email = ?";

        $stmt = mysqli_prepare($conn, $check_email);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "s",
                $email
            );

            mysqli_stmt_execute($stmt);

            mysqli_stmt_store_result($stmt);


            if (mysqli_stmt_num_rows($stmt) > 0) {

                $message = "This email is already registered.";
                $message_type = "danger";

                mysqli_stmt_close($stmt);
            } else {

                mysqli_stmt_close($stmt);


                /* Hash password */

                $hashed_password = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );


                /* Insert donor */

                $sql = "INSERT INTO donors
                        (name, email, password, blood_type, contact)
                        VALUES (?, ?, ?, ?, ?)";

                $stmt = mysqli_prepare(
                    $conn,
                    $sql
                );


                if ($stmt) {

                    mysqli_stmt_bind_param(
                        $stmt,
                        "sssss",
                        $name,
                        $email,
                        $hashed_password,
                        $blood_type,
                        $contact
                    );


                    if (mysqli_stmt_execute($stmt)) {

                        $message = "Registration successful! You can now login.";
                        $message_type = "success";

                        /* Clear form fields after successful registration */
                        $_POST = [];
                    } else {

                        $message = "Registration failed. Please try again.";
                        $message_type = "danger";
                    }


                    mysqli_stmt_close($stmt);
                } else {

                    $message = "Something went wrong. Please try again.";
                    $message_type = "danger";
                }
            }
        } else {

            $message = "Something went wrong. Please try again.";
            $message_type = "danger";
        }
    }
}


/* =========================
   HEADER SETTINGS
========================= */

$page_title = "Register | LifeDrop";
$current_page = "";
$hide_auth_buttons = false;


/* =========================
   HEADER
========================= */

require "includes/header.php";

?>


<style>
    /* =========================
   REGISTER PAGE
========================= */

    .register-page {

        min-height: 75vh;

        display: flex;

        justify-content: center;

        align-items: center;

        padding: 50px 20px;

        background:
            linear-gradient(135deg,
                #fff7f8 0%,
                #ffffff 55%,
                #fff1f3 100%);

    }


    /* =========================
   REGISTER CARD
========================= */

    .register-card {

        width: 100%;

        max-width: 650px;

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

    .register-heading {

        text-align: center;

        margin-bottom: 30px;

    }


    .register-icon {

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


    .register-heading h1 {

        margin: 0 0 8px;

        font-size: 28px;

        font-weight: 800;

        color: #202124;

    }


    .register-heading p {

        margin: 0;

        font-size: 14px;

        color: #6b7280;

        line-height: 1.6;

    }


    /* =========================
   ALERT
========================= */

    .register-alert {

        padding: 13px 15px;

        margin-bottom: 20px;

        border-radius: 9px;

        font-size: 14px;

    }


    .register-alert.danger {

        background: #fff1f2;

        border: 1px solid #fecdd3;

        color: #be123c;

    }


    .register-alert.success {

        background: #ecfdf3;

        border: 1px solid #bbf7d0;

        color: #15803d;

    }


    /* =========================
   FORM
========================= */

    .register-form-group {

        margin-bottom: 20px;

    }


    .register-form-group label {

        display: block;

        margin-bottom: 8px;

        font-size: 14px;

        font-weight: 600;

        color: #374151;

    }


    .register-input,
    .register-select {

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


    .register-input:focus,
    .register-select:focus {

        border-color: #df3048;

        box-shadow:
            0 0 0 3px rgba(223, 48, 72, 0.10);

    }


    /* =========================
   TWO COLUMN FORM
========================= */

    .form-row {

        display: grid;

        grid-template-columns: 1fr 1fr;

        gap: 18px;

    }


    /* =========================
   PASSWORD
========================= */

    .password-wrapper {

        position: relative;

    }


    .password-wrapper .register-input {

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
   PASSWORD REQUIREMENT
========================= */

    .password-help {

        margin-top: -10px;

        margin-bottom: 20px;

        font-size: 12px;

        line-height: 1.6;

        color: #6b7280;

    }


    /* =========================
   REGISTER BUTTON
========================= */

    .register-button-main {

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


    .register-button-main:hover {

        background: #c9273e;

        transform: translateY(-1px);

    }


    /* =========================
   LOGIN
========================= */

    .login-prompt {

        text-align: center;

        margin-top: 25px;

        padding-top: 22px;

        border-top: 1px solid #eeeeee;

        font-size: 14px;

        color: #414a5f;

    }


    .login-prompt a {

        color: #df3048;

        text-decoration: none;

        font-weight: 700;

    }


    .login-prompt a:hover {

        text-decoration: underline;

    }


    /* =========================
   MOBILE
========================= */

    @media (max-width: 576px) {

        .register-page {

            padding: 35px 15px;

        }


        .register-card {

            padding: 30px 22px;

            border-radius: 16px;

        }


        .register-heading h1 {

            font-size: 24px;

        }


        .form-row {

            grid-template-columns: 1fr;

            gap: 0;

        }

    }
</style>


<!-- =========================
     REGISTER PAGE
========================= -->

<section class="register-page">


    <div class="register-card">


        <!-- HEADER -->

        <div class="register-heading">

            <div class="register-icon">
                🩸
            </div>


            <h1>
                Create Your Donor Account
            </h1>


            <p>
                Join LifeDrop and be part of a life-saving community.
            </p>

        </div>


        <!-- MESSAGE -->

        <?php if (!empty($message)): ?>

            <div class="register-alert <?php echo $message_type; ?>">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php endif; ?>


        <!-- REGISTER FORM -->

        <form
            method="POST"
            action=""
            autocomplete="on">


            <!-- NAME -->

            <div class="register-form-group">

                <label for="name">
                    Full Name
                </label>


                <input
                    type="text"
                    id="name"
                    name="name"
                    class="register-input"
                    placeholder="Enter your full name"
                    value="<?php echo isset($_POST["name"]) ? htmlspecialchars($_POST["name"]) : ""; ?>"
                    autocomplete="name"
                    required>

            </div>


            <!-- EMAIL -->

            <div class="register-form-group">

                <label for="email">
                    Email Address
                </label>


                <input
                    type="email"
                    id="email"
                    name="email"
                    class="register-input"
                    placeholder="example@email.com"
                    value="<?php echo isset($_POST["email"]) ? htmlspecialchars($_POST["email"]) : ""; ?>"
                    autocomplete="email"
                    required>

            </div>


            <!-- BLOOD TYPE + CONTACT -->

            <div class="form-row">


                <div class="register-form-group">

                    <label for="blood_type">
                        Blood Type
                    </label>


                    <select
                        id="blood_type"
                        name="blood_type"
                        class="register-select"
                        required>

                        <option value="">
                            Select blood type
                        </option>

                        <option value="A+"
                            <?php echo (isset($_POST["blood_type"]) && $_POST["blood_type"] == "A+") ? "selected" : ""; ?>>
                            A+
                        </option>

                        <option value="A-"
                            <?php echo (isset($_POST["blood_type"]) && $_POST["blood_type"] == "A-") ? "selected" : ""; ?>>
                            A-
                        </option>

                        <option value="B+"
                            <?php echo (isset($_POST["blood_type"]) && $_POST["blood_type"] == "B+") ? "selected" : ""; ?>>
                            B+
                        </option>

                        <option value="B-"
                            <?php echo (isset($_POST["blood_type"]) && $_POST["blood_type"] == "B-") ? "selected" : ""; ?>>
                            B-
                        </option>

                        <option value="AB+"
                            <?php echo (isset($_POST["blood_type"]) && $_POST["blood_type"] == "AB+") ? "selected" : ""; ?>>
                            AB+
                        </option>

                        <option value="AB-"
                            <?php echo (isset($_POST["blood_type"]) && $_POST["blood_type"] == "AB-") ? "selected" : ""; ?>>
                            AB-
                        </option>

                        <option value="O+"
                            <?php echo (isset($_POST["blood_type"]) && $_POST["blood_type"] == "O+") ? "selected" : ""; ?>>
                            O+
                        </option>

                        <option value="O-"
                            <?php echo (isset($_POST["blood_type"]) && $_POST["blood_type"] == "O-") ? "selected" : ""; ?>>
                            O-
                        </option>

                    </select>

                </div>


                <div class="register-form-group">

                    <label for="contact">
                        Contact Number
                    </label>


                    <input
                        type="text"
                        id="contact"
                        name="contact"
                        class="register-input"
                        placeholder="e.g. 0123456789"
                        value="<?php echo isset($_POST["contact"]) ? htmlspecialchars($_POST["contact"]) : ""; ?>"
                        autocomplete="tel"
                        required>

                </div>


            </div>


            <!-- PASSWORD -->

            <div class="form-row">


                <div class="register-form-group">

                    <label for="password">
                        Password
                    </label>


                    <div class="password-wrapper">


                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="register-input"
                            placeholder="Enter your password"
                            autocomplete="new-password"
                            required>


                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword('password', 'passwordIcon')"
                            aria-label="Show password">

                            <img
                                src="images/eye-close.png"
                                id="passwordIcon"
                                alt="Show password">

                        </button>


                    </div>

                </div>


                <!-- CONFIRM PASSWORD -->

                <div class="register-form-group">

                    <label for="confirm_password">
                        Confirm Password
                    </label>


                    <div class="password-wrapper">


                        <input
                            type="password"
                            id="confirm_password"
                            name="confirm_password"
                            class="register-input"
                            placeholder="Re-enter your password"
                            autocomplete="new-password"
                            required>


                        <button
                            type="button"
                            class="password-toggle"
                            onclick="togglePassword('confirm_password', 'confirmPasswordIcon')"
                            aria-label="Show password">

                            <img
                                src="images/eye-close.png"
                                id="confirmPasswordIcon"
                                alt="Show password">

                        </button>


                    </div>

                </div>


            </div>


            <!-- PASSWORD HELP -->

            <div class="password-help">

                Password must be at least 8 characters,
                include an uppercase letter, lowercase letter,
                number, and special character.

            </div>


            <!-- REGISTER BUTTON -->

            <button
                type="submit"
                class="register-button-main">
                Create Donor Account
            </button>


        </form>


        <!-- LOGIN -->

        <div class="login-prompt">

            Already have an account?

            <a href="login.php">
                Login here
            </a>

        </div>


    </div>


</section>


<script>
    /* =========================
   SHOW / HIDE PASSWORD
========================= */

    function togglePassword(inputId, iconId) {

        const password =
            document.getElementById(inputId);

        const icon =
            document.getElementById(iconId);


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