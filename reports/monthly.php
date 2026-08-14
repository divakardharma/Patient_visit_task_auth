<?php

require_once "../config/db.php";
require_once "../includes/header.php";

$visitMonthlySql = "SELECT
                        YEAR(visit_date) AS visit_year,
                        MONTH(visit_date) AS visit_month,
                        COUNT(*) AS total_visits

                    FROM visits

                    WHERE visit_date >= DATE_SUB(
                        CURDATE(),
                        INTERVAL 5 MONTH
                    )

                    GROUP BY
                        YEAR(visit_date),
                        MONTH(visit_date)

                    ORDER BY
                        visit_year,
                        visit_month";

$visitMonthlyResult = mysqli_query(
    $conn,
    $visitMonthlySql
);



$patientMonthlySql = "SELECT
                          YEAR(join_date) AS join_year,
                          MONTH(join_date) AS join_month,
                          COUNT(*) AS total_patients

                      FROM patients

                      GROUP BY
                          YEAR(join_date),
                          MONTH(join_date)

                      ORDER BY
                          join_year,
                          join_month";

$patientMonthlyResult = mysqli_query(
    $conn,
    $patientMonthlySql
);




$joinMonthVisitSql = "SELECT
                          YEAR(p.join_date) AS join_year,
                          MONTH(p.join_date) AS join_month,
                          COUNT(v.visit_id) AS total_visits

                      FROM patients p

                      LEFT JOIN visits v
                      ON p.patient_id = v.patient_id

                      GROUP BY
                          YEAR(p.join_date),
                          MONTH(p.join_date)

                      ORDER BY
                          join_year,
                          join_month";

$joinMonthVisitResult = mysqli_query(
    $conn,
    $joinMonthVisitSql
);


?>

<div class="d-flex align-items-center gap-2 mb-4">
    <div class="icon-circle bg-primary-subtle text-primary" style="width:50px;height:50px;">
        <i class="bi bi-calendar3 fs-4"></i>
    </div>
    <h2 class="fw-bold mb-0">Monthly Healthcare Reports</h2>
</div>


<!-- VISITS PER MONTH -->

<div class="card border-0 shadow-sm hover-card mb-4">

    <div class="card-header bg-white border-bottom fw-semibold d-flex align-items-center gap-2 text-primary">
        <i class="bi bi-graph-up-arrow"></i>
        Visits Per Month <span class="text-muted small fw-normal ms-1">(Last 6 Months)</span>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th>Year</th>

                        <th>Month</th>

                        <th>Total Visits</th>

                    </tr>

                </thead>

                <tbody>

                <?php while (
                    $row = mysqli_fetch_assoc(
                        $visitMonthlyResult
                    )
                ) { ?>

                    <tr>

                        <td><?php echo $row["visit_year"]; ?></td>

                        <td><?php echo $row["visit_month"]; ?></td>

                        <td>
                            <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill px-3">
                                <?php echo $row["total_visits"]; ?>
                            </span>
                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>
        </div>

    </div>

</div>



<!-- PATIENTS JOINED -->

<div class="card border-0 shadow-sm hover-card mb-4">

    <div class="card-header bg-white border-bottom fw-semibold d-flex align-items-center gap-2 text-success">
        <i class="bi bi-person-plus-fill"></i>
        Patients Joined Per Month
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th>Year</th>

                        <th>Month</th>

                        <th>Total Patients</th>

                    </tr>

                </thead>

                <tbody>

                <?php while (
                    $row = mysqli_fetch_assoc(
                        $patientMonthlyResult
                    )
                ) { ?>

                    <tr>

                        <td><?php echo $row["join_year"]; ?></td>

                        <td><?php echo $row["join_month"]; ?></td>

                        <td>
                            <span class="badge bg-success-subtle text-success-emphasis rounded-pill px-3">
                                <?php echo $row["total_patients"]; ?>
                            </span>
                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>
        </div>

    </div>

</div>



<!-- VISITS LINKED TO JOIN MONTH -->

<div class="card border-0 shadow-sm hover-card mb-4">

    <div class="card-header bg-white border-bottom fw-semibold d-flex align-items-center gap-2 text-warning-emphasis">
        <i class="bi bi-link-45deg"></i>
        Visits By Patient Join Month
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th>Join Year</th>

                        <th>Join Month</th>

                        <th>Total Visits</th>

                    </tr>

                </thead>

                <tbody>

                <?php while (
                    $row = mysqli_fetch_assoc(
                        $joinMonthVisitResult
                    )
                ) { ?>

                    <tr>

                        <td><?php echo $row["join_year"]; ?></td>

                        <td><?php echo $row["join_month"]; ?></td>

                        <td>
                            <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3">
                                <?php echo $row["total_visits"]; ?>
                            </span>
                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>
        </div>

    </div>

</div>


<div class="mb-4">
    <a href="../index.php" class="btn btn-outline-secondary rounded-pill px-4">
        <i class="bi bi-arrow-left me-1"></i> Back to Home
    </a>
</div>


<style>
    .icon-circle {
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .hover-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hover-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 1rem 2rem rgba(0,0,0,.1) !important;
    }
</style>


<?php

require_once "../includes/footer.php";

?>