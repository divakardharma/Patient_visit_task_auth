<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user_id"])) {
    header("Location: /Patient_visit_task_auth/login.php");
    exit();
}

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Healthcare Mini System</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet">

    <style>
        .navbar-brand i {
            font-size: 1.3rem;
        }
        .nav-link-custom {
            color: rgba(255,255,255,.85) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            border-radius: 6px;
            transition: background 0.15s ease;
        }
        .nav-link-custom:hover,
        .nav-link-custom.active {
            background: rgba(255,255,255,.15);
            color: #fff !important;
        }
        .navbar-sticky {
            position: sticky;
            top: 0;
            z-index: 1030;
        }
        .btn-logout {
            background: rgba(255,255,255,.15);
            color: #fff;
            border: 1px solid rgba(255,255,255,.3);
            transition: background 0.15s ease;
        }
        .btn-logout:hover {
            background: rgba(255,255,255,.3);
            color: #fff;
        }
    </style>

</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary navbar-sticky shadow-sm">

    <div class="container">

        <a href="/Patient_visit_task_auth/index.php" class="navbar-brand fw-bold d-flex align-items-center gap-2">
            <i class="bi bi-heart-pulse-fill"></i>
            Healthcare System
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNav"
            aria-controls="mainNav"
            aria-expanded="false"
            aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">

            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">

                <li class="nav-item">
                    <a href="/Patient_visit_task_auth/patients/list.php" class="nav-link nav-link-custom d-flex align-items-center gap-1">
                        <i class="bi bi-people-fill"></i> Patients
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/Patient_visit_task_auth/visits/list.php" class="nav-link nav-link-custom d-flex align-items-center gap-1">
                        <i class="bi bi-calendar2-check-fill"></i> Visits
                    </a>
                </li>



                <li class="nav-item dropdown">
                    <a
                        href="#"
                        class="nav-link nav-link-custom dropdown-toggle d-flex align-items-center gap-1"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                        <i class="bi bi-bar-chart-line-fill"></i> Reports
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><a class="dropdown-item" href="/Patient_visit_task_auth/reports/summary.php"><i class="bi bi-clipboard-data me-2"></i>Summary</a></li>
                        <li><a class="dropdown-item" href="/Patient_visit_task_auth/reports/followups.php"><i class="bi bi-bell-fill me-2"></i>Follow-Ups</a></li>
                        <li><a class="dropdown-item" href="/Patient_visit_task_auth/reports/monthly.php"><i class="bi bi-calendar3 me-2"></i>Monthly</a></li>
                        <li><a class="dropdown-item" href="/Patient_visit_task_auth/reports/birthdays.php"><i class="bi bi-cake2-fill me-2"></i>Birthdays</a></li>
                        <!-- <li><a class="dropdown-item" href="/Patient_visit_task_auth/reports/charts.php"><i class="bi bi-graph-up me-2"></i>Charts</a></li> -->
                    </ul>
                </li>

                <?php if (isset($_SESSION["username"])) { ?>

                    <li class="nav-item ms-lg-2">
                        <span class="text-white-50 small d-flex align-items-center gap-1">
                            <i class="bi bi-person-circle"></i>
                            <?php echo htmlspecialchars($_SESSION["username"]); ?>
                        </span>
                    </li>
    
                <?php } ?>

                <li class="nav-item ms-lg-2">
                    <a href="/Patient_visit_task_auth/logout.php"
                       class="btn btn-logout btn-sm rounded-pill px-3 d-flex align-items-center gap-1"
                       onclick="return confirm('Are you sure you want to logout?');">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<div class="container py-4">