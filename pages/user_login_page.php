<?php
session_start();
include('../config/dbconn.php');

if (isset($_SESSION['id'])) {
    header('Location: user_index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no, minimum-scale=1, maximum-scale=1, user-scalable=no" />
    <title>Beyond Kind - Login</title>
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

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 100px 20px 40px;
        }

        .login-card {
            background: #fff;
            border-radius: 14px;
            padding: 44px 40px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 24px 64px rgba(0, 0, 0, 0.18);
        }

        .login-card .brand-logo {
            display: block;
            margin: 0 auto 24px;
            max-height: 50px;
        }

        .login-card h2 {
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

        .login-footer-links {
            display: flex;
            justify-content: space-between;
            margin-top: 18px;
            font-size: 0.9rem;
        }

        .login-footer-links a {
            color: #009970;
        }

        .login-footer-links a:hover {
            color: #004d35;
        }

        .alert {
            border-radius: 8px;
            font-size: 0.9rem;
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

    <!-- Login Card -->
    <div class="login-wrapper">
        <div class="login-card">
            <img src="../images/logo20.jpg" alt="Beyond Kind" class="brand-logo">
            <h2>Welcome Back</h2>

            <?php if (isset($_SESSION['msg'])): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($_SESSION['msg']); unset($_SESSION['msg']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_SESSION['success'])): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="user_login.php">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" class="form-control" id="username" name="username"
                        placeholder="Enter your username" required autofocus>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password"
                        placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-bk">Login</button>
            </form>

            <div class="login-footer-links">
                <a href="user_signup.php">Create an account</a>
                <a href="../index.html">Back to Home</a>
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
