<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

require_once "includes/header.php";
?>


<div class="p-2 mb-5 rounded-4 text-white text-center"
     style="background: linear-gradient(135deg, #0d6efd, #0a58ca);">

    <i class="bi bi-heart-pulse-fill display-4 mb-1 d-block"></i>

    <h2 class="fw-bold mb-1">
        Healthcare Mini System
    </h2>

    <p class="mb-0 opacity-75">
        Patient Visit & Follow-Up 
    </p>

</div>


<div class="row g-4">


    <!-- Patients -->

    <div class="col-md-4">

        <div class="card border-0 shadow-sm h-100 hover-card">

            <div class="card-body text-center py-5">

                <div class="icon-circle bg-primary-subtle text-primary mx-auto mb-3">
                    <i class="bi bi-people-fill fs-2"></i>
                </div>

                <h4 class="fw-semibold">Patients</h4>

                <p class="text-muted small">
                    Register, search and manage patient records
                </p>

                <a href="patients/list.php" class="btn btn-primary rounded-pill px-4 mt-2">
                    View Patients <i class="bi bi-arrow-right ms-1"></i>
                </a>

            </div>

        </div>

    </div>


    <!-- Visits -->

    <div class="col-md-4">

        <div class="card border-0 shadow-sm h-100 hover-card">

            <div class="card-body text-center py-5">

                <div class="icon-circle bg-success-subtle text-success mx-auto mb-3">
                    <i class="bi bi-calendar2-check-fill fs-2"></i>
                </div>

                <h4 class="fw-semibold">Visits</h4>

                <p class="text-muted small">
                    Log visits and track upcoming follow-ups
                </p>

                <a href="visits/list.php" class="btn btn-success rounded-pill px-4 mt-2">
                    View Visits <i class="bi bi-arrow-right ms-1"></i>
                </a>

            </div>

        </div>

    </div>


    <!-- Reports -->

    <div class="col-md-4">

        <div class="card border-0 shadow-sm h-100 hover-card">

            <div class="card-body text-center py-5">

                <div class="icon-circle bg-warning-subtle text-warning mx-auto mb-3">
                    <i class="bi bi-bar-chart-line-fill fs-2"></i>
                </div>

                <h4 class="fw-semibold">Reports</h4>

                <p class="text-muted small mb-3">
                    Summary, follow-ups, monthly & birthday reports
                </p>

                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="reports/summary.php" class="btn btn-outline-warning btn-sm rounded-pill">Summary</a>
                    <a href="reports/followups.php" class="btn btn-outline-warning btn-sm rounded-pill">Follow-Ups</a>
                    <a href="reports/monthly.php" class="btn btn-outline-warning btn-sm rounded-pill">Monthly</a>
                    <a href="reports/birthdays.php" class="btn btn-outline-warning btn-sm rounded-pill">Birthdays</a>
                    <a href="reports/charts.php" class="btn btn-outline-warning btn-sm rounded-pill">Charts</a>
                </div>

            </div>

        </div>

    </div>


</div>


<style>
    .icon-circle {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .hover-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .hover-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 1rem 2rem rgba(0,0,0,.1) !important;
    }
</style>


<?php
require_once "includes/footer.php";
?>