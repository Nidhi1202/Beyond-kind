<?php
session_start();
include('../config/dbconn.php');

if (isset($_SESSION['id'])) {
    header('Location: user_index.php');
    exit;
}

$errors  = [];
$success = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $full_name        = trim($_POST['full_name']        ?? '');
    $username         = trim($_POST['username']         ?? '');
    $email            = trim($_POST['email']            ?? '');
    $password         = $_POST['password']         ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // --- Validation ---
    if (empty($full_name) || empty($username) || empty($email) || empty($password)) {
        $errors[] = "All fields are required.";
    }
    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    if (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters long.";
    }
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // --- Check for duplicate username ---
    if (empty($errors)) {
        $stmt = mysqli_prepare($dbconn, "SELECT user_id FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = "That username is already taken. Please choose another.";
        }
        mysqli_stmt_close($stmt);
    }

    // --- Check for duplicate email ---
    if (empty($errors)) {
        $stmt = mysqli_prepare($dbconn, "SELECT user_id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);
        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = "An account with that email already exists.";
        }
        mysqli_stmt_close($stmt);
    }

    // --- Insert new user ---
    if (empty($errors)) {
        $hashed   = password_hash($password, PASSWORD_BCRYPT);
        $created  = date("Y-m-d H:i:s");

        $stmt = mysqli_prepare($dbconn,
            "INSERT INTO users (full_name, username, email, password, created_at) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssss", $full_name, $username, $email, $hashed, $created);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = "Account created successfully! You can now log in.";
            mysqli_stmt_close($stmt);
            header('Location: user_login_page.php');
            exit;
        } else {
            $errors[] = "Registration failed. Please try again later.";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no, minimum-scale=1, maximum-scale=1, user-scalable=no" />
    <title>Beyond Kind - Sign Up</title>
    <link rel="icon" type="image" href="../images/logo20.jpg" sizes="192x192">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
        integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">

    <!-- Site styles -->
    <link rel="stylesheet" type="text/css" href="../add.css">
    <link rel="stylesheet" type="text/css" href="../style.css">
    <link href="../boxicons/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../fontawesome/css/all.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200;300;400;500&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #009970 0%, #004d35 100%);
            min-height: 100vh;
        }

        .signup-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 100px 20px 40px;
        }

        .signup-card {
            background: #fff;
            border-radius: 14px;
            padding: 44px 40px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 24px 64px rgba(0, 0, 0, 0.18);
        }

        .signup-card .brand-logo {
            display: block;
            margin: 0 auto 24px;
            max-height: 50px;
        }

        .signup-card h2 {
            color: #009970;
            text-align: center;
            font-family: 'Oswald', sans-serif;
            font-size: 1.8rem;
            margin-bottom: 28px;
        }

        .form-control:focus {
            border-color: #009970;
            box-shadow: 0 0 0 0.2rem rgba(0, 153, 112, 0.2);
        }

        .btn-bk {
            background-color: #009970;
            color: #fff;
            border: none;
            width: 100%;
            padding: 12px;
            border-radius: 6px;
            font-size: 1rem;
            font-family: 'Oswald', sans-serif;
            letter-spacing: 0.5px;
            margin-top: 8px;
            transition: background-color 0.3s;
        }

        .btn-bk:hover {
            background-color: #007a59;
            color: #fff;
        }

        .signup-footer-links {
            text-align: center;
            margin-top: 18px;
            font-size: 0.9rem;
        }

        .signup-footer-links a {
            color: #009970;
        }

        .signup-footer-links a:hover {
            color: #004d35;
        }

        .alert {
            border-radius: 8px;
            font-size: 0.9rem;
        }

        .password-hint {
            font-size: 0.8rem;
            color: #888;
            margin-top: 4px;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <div class="container-fluid menu">
        <nav class="navbar navbar-expand-lg my-navbar">
            <a class="navbar-brand" href="../index.html">
                <img src="../images/logo20.jpg" height="50" width="250" alt="Beyond Kind" loading="lazy">
            </a>
            <button class="navbar-toggler custom-toggler" type="button" data-toggle="collapse"
                data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a class="nav-link" href="../index.html">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="../aboutus.html">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="../events.html">Events</a></li>
                    <li class="nav-item"><a class="nav-link" href="../Donation.html">Donation</a></li>
                    <li class="nav-item"><a class="nav-link" href="../NGO list.html">NGO List</a></li>
                </ul>
            </div>
        </nav>
    </div>

    <!-- Sign Up Card -->
    <div class="signup-wrapper">
        <div class="signup-card">
            <img src="../images/logo20.jpg" alt="Beyond Kind" class="brand-logo">
            <h2>Create Account</h2>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0 pl-3">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="user_signup.php">
                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" class="form-control" id="full_name" name="full_name"
                        placeholder="Your full name"
                        value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>"
                        required autofocus>
                </div>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" class="form-control" id="username" name="username"
                        placeholder="Choose a username"
                        value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                        required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email"
                        placeholder="your@email.com"
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                        required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password"
                        placeholder="Create a password" required>
                    <p class="password-hint">Minimum 6 characters.</p>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" class="form-control" id="confirm_password"
                        name="confirm_password" placeholder="Repeat your password" required>
                </div>
                <button type="submit" class="btn btn-bk">Create Account</button>
            </form>

            <div class="signup-footer-links">
                <p>Already have an account? <a href="user_login_page.php">Log in here</a></p>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"
        integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo"
        crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"
        integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI"
        crossorigin="anonymous"></script>

    <script>
        $(document).ready(function () {
            $(window).scroll(function () {
                if ($(window).scrollTop() > 60) {
                    $('.my-navbar').addClass('navbar-scroll');
                } else {
                    $('.my-navbar').removeClass('navbar-scroll');
                }
            });
        });
    </script>

</body>
</html>
