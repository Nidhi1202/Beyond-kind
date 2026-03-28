<?php
session_start();

// Redirect to login if not logged in
if (!isset($_SESSION['id'])) {
    header('Location: user_login_page.php');
    exit;
}

include('../config/dbconn.php');

$username  = htmlspecialchars($_SESSION['username']  ?? 'User');
$full_name = htmlspecialchars($_SESSION['full_name'] ?? $username);

// Fetch recent login history for this user
$uid      = $_SESSION['id'];
$log_stmt = mysqli_prepare($dbconn,
    "SELECT action, date FROM logs WHERE user_id = ? ORDER BY date DESC LIMIT 5");
mysqli_stmt_bind_param($log_stmt, "i", $uid);
mysqli_stmt_execute($log_stmt);
$log_result = mysqli_stmt_get_result($log_stmt);
$logs = mysqli_fetch_all($log_result, MYSQLI_ASSOC);
mysqli_stmt_close($log_stmt);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no, minimum-scale=1, maximum-scale=1, user-scalable=no" />
    <title>Beyond Kind - Dashboard</title>
    <link rel="icon" type="image" href="../images/logo20.jpg" sizes="192x192">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
        integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Site styles -->
    <link rel="stylesheet" type="text/css" href="../add.css">
    <link rel="stylesheet" type="text/css" href="../style.css">
    <link href="../boxicons/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../fontawesome/css/all.css">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200;300;400;500&display=swap" rel="stylesheet">

    <style>
        .dashboard-header {
            background: linear-gradient(135deg, #009970 0%, #004d35 100%);
            color: white;
            padding: 80px 0 50px;
            text-align: center;
        }

        .dashboard-header h1 {
            font-family: 'Oswald', sans-serif;
            font-size: 2.4rem;
            margin-bottom: 8px;
        }

        .dashboard-header p {
            opacity: 0.85;
            font-size: 1.1rem;
        }

        .dashboard-header .avatar {
            width: 90px;
            height: 90px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2.2rem;
        }

        .dashboard-section {
            padding: 60px 0;
        }

        .quick-card {
            background: white;
            border-radius: 12px;
            padding: 30px 24px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .quick-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.14);
            text-decoration: none;
            color: inherit;
        }

        .quick-card .icon {
            width: 64px;
            height: 64px;
            background: #e8f7f3;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            font-size: 1.6rem;
            color: #009970;
        }

        .quick-card h5 {
            font-family: 'Oswald', sans-serif;
            color: #2f3542;
            margin-bottom: 8px;
        }

        .quick-card p {
            font-size: 0.88rem;
            color: #777;
            margin: 0;
        }

        .section-title {
            font-family: 'Oswald', sans-serif;
            color: #009970;
            margin-bottom: 6px;
        }

        .divider {
            width: 50px;
            height: 3px;
            background: #009970;
            border-radius: 2px;
            margin-bottom: 30px;
        }

        .log-table th {
            background: #009970;
            color: white;
            font-family: 'Oswald', sans-serif;
            font-weight: 400;
            letter-spacing: 0.5px;
        }

        .btn-logout {
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.7);
            color: white;
            border-radius: 6px;
            padding: 8px 22px;
            font-family: 'Oswald', sans-serif;
            transition: 0.3s;
        }

        .btn-logout:hover {
            background: white;
            color: #009970;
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
                    <li class="nav-item"><a class="nav-link text-danger font-weight-bold"
                        href="user_logout.php">Logout</a></li>
                </ul>
            </div>
        </nav>
    </div>

    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <div class="avatar"><i class="fa fa-user"></i></div>
        <h1>Hello, <?php echo $full_name; ?>!</h1>
        <p>Welcome to your Beyond Kind dashboard.</p>
        <a href="user_logout.php" class="btn btn-logout mt-2">
            <i class="fa fa-sign-out-alt mr-1"></i> Logout
        </a>
    </div>

    <!-- Quick Actions -->
    <div class="dashboard-section">
        <div class="container">
            <h3 class="section-title" data-aos="fade-up">Quick Actions</h3>
            <div class="divider" data-aos="fade-up"></div>

            <div class="row">
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <a href="../Donation.html" class="quick-card">
                        <div class="icon"><i class="fa fa-hands-helping"></i></div>
                        <h5>Make a Donation</h5>
                        <p>Contribute to a cause and make a difference today.</p>
                    </a>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <a href="../events.html" class="quick-card">
                        <div class="icon"><i class="fa fa-calendar-alt"></i></div>
                        <h5>Browse Events</h5>
                        <p>Discover upcoming events organised by listed NGOs.</p>
                    </a>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <a href="../NGO list.html" class="quick-card">
                        <div class="icon"><i class="fa fa-list-alt"></i></div>
                        <h5>NGO Directory</h5>
                        <p>Search and explore NGOs across the country.</p>
                    </a>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="400">
                    <a href="../Donation Perks.html" class="quick-card">
                        <div class="icon"><i class="fa fa-star"></i></div>
                        <h5>Donation Perks</h5>
                        <p>See the rewards you earn for your generosity.</p>
                    </a>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="500">
                    <a href="../Profile.html" class="quick-card">
                        <div class="icon"><i class="fa fa-user-edit"></i></div>
                        <h5>My Profile</h5>
                        <p>View and update your personal information.</p>
                    </a>
                </div>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="600">
                    <a href="../aboutus.html" class="quick-card">
                        <div class="icon"><i class="fa fa-info-circle"></i></div>
                        <h5>About Beyond Kind</h5>
                        <p>Learn more about our mission and vision.</p>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="container pb-5">
        <h3 class="section-title" data-aos="fade-up">Recent Activity</h3>
        <div class="divider" data-aos="fade-up"></div>

        <?php if (!empty($logs)): ?>
            <div class="table-responsive" data-aos="fade-up">
                <table class="table table-bordered log-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Activity</th>
                            <th>Date &amp; Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($logs as $i => $log): ?>
                            <tr>
                                <td><?php echo $i + 1; ?></td>
                                <td><?php echo htmlspecialchars(ucfirst($log['action'])); ?></td>
                                <td><?php echo htmlspecialchars($log['date']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted">No activity recorded yet.</p>
        <?php endif; ?>
    </div>

    <button onclick="topFunction()" id="topbtn"><i class="fa fa-arrow-up" aria-hidden="true"></i></button>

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
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
        $(document).ready(function () {
            $(window).scroll(function () {
                if ($(window).scrollTop() > 60) {
                    $('.my-navbar').addClass('navbar-scroll');
                } else {
                    $('.my-navbar').removeClass('navbar-scroll');
                }
            });
        });
        myButton = document.getElementById("topbtn");
        window.onscroll = function () {
            if (document.body.scrollTop > 40 || document.documentElement.scrollTop > 40) {
                myButton.style.display = "Block";
            } else {
                myButton.style.display = "none";
            }
        };
        function topFunction() {
            document.body.scrollTop = 0;
            document.documentElement.scrollTop = 0;
        }
    </script>

</body>
</html>
