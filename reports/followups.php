<?php

require_once "../config/db.php";

require_once "../includes/header.php";





$upcomingSql = "SELECT v.visit_id, p.name AS patient_name, v.visit_date, v.follow_up_due,
                DATEDIFF( v.follow_up_due, CURDATE() ) AS days_remaining
                FROM visits v

                INNER JOIN patients p ON v.patient_id = p.patient_id

                WHERE v.follow_up_due BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)

                ORDER BY v.follow_up_due ASC";

$upcomingResult = mysqli_query($conn, $upcomingSql);



$overdueSql = "SELECT v.visit_id, p.name AS patient_name, v.visit_date, v.follow_up_due,
               DATEDIFF( CURDATE(), v.follow_up_due ) AS days_overdue
               FROM visits v

                INNER JOIN patients p
                ON v.patient_id = p.patient_id

                WHERE v.follow_up_due < CURDATE()

                ORDER BY v.follow_up_due ASC";

$overdueResult = mysqli_query($conn, $overdueSql);






$missedSql = "SELECT v.visit_id,  p.name AS patient_name, v.visit_date, v.follow_up_due
              FROM visits v

              INNER JOIN patients p
              ON v.patient_id = p.patient_id

              WHERE v.follow_up_due < CURDATE()

              AND NOT EXISTS (  SELECT 1 FROM visits v2 WHERE v2.patient_id = v.patient_id AND v2.visit_date > v.follow_up_due )
            
              ORDER BY v.follow_up_due ASC";

$missedResult = mysqli_query($conn, $missedSql);

?>

<div class="d-flex align-items-center gap-2 mb-4">
    <div class="icon-circle bg-primary-subtle text-primary" style="width:50px;height:50px;">
        <i class="bi bi-bell-fill fs-4"></i>
    </div>
    <h2 class="fw-bold mb-0">Follow-up Reports</h2>
</div>


<!-- UPCOMING -->

<div class="card border-0 shadow-sm hover-card mb-4">

    <div class="card-header bg-white border-bottom fw-semibold d-flex align-items-center gap-2 text-success">
        <i class="bi bi-hourglass-split"></i>
        Upcoming Follow-ups
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th>Patient</th>
                        <th>Visit Date</th>
                        <th>Follow-up Due</th>
                        <th>Days Remaining</th>

                    </tr>

                </thead>

                <tbody>

                <?php while ($row = mysqli_fetch_assoc($upcomingResult)) { ?>

                    <tr>

                        <td class="fw-semibold"><?php echo htmlspecialchars($row["patient_name"]); ?></td>

                        <td><?php echo $row["visit_date"]; ?></td>

                        <td><?php echo $row["follow_up_due"]; ?></td>

                        <td>
                            <span class="badge bg-success-subtle text-success-emphasis rounded-pill px-3">
                                <?php echo $row["days_remaining"]; ?> days
                            </span>
                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>
        </div>

    </div>

</div>



<!-- OVERDUE -->

<div class="card border-0 shadow-sm hover-card mb-4">

    <div class="card-header bg-white border-bottom fw-semibold d-flex align-items-center gap-2 text-danger">
        <i class="bi bi-exclamation-triangle-fill"></i>
        Overdue Follow-ups
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th>Patient</th>
                        <th>Visit Date</th>
                        <th>Follow-up Due</th>
                        <th>Days Overdue</th>

                    </tr>

                </thead>

                <tbody>

                <?php while ($row = mysqli_fetch_assoc($overdueResult)) { ?>

                    <tr>

                        <td class="fw-semibold"><?php echo htmlspecialchars($row["patient_name"]); ?></td>

                        <td><?php echo $row["visit_date"]; ?></td>

                        <td><?php echo $row["follow_up_due"]; ?></td>

                        <td>
                            <span class="badge bg-danger-subtle text-danger-emphasis rounded-pill px-3">
                                <?php echo $row["days_overdue"]; ?> days
                            </span>
                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>
        </div>

    </div>

</div>



<!-- MISSED -->

<div class="card border-0 shadow-sm hover-card mb-4">

    <div class="card-header bg-white border-bottom fw-semibold d-flex align-items-center gap-2 text-warning-emphasis">
        <i class="bi bi-x-octagon-fill"></i>
        Missed Follow-ups
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th>Patient</th>
                        <th>Visit Date</th>
                        <th>Follow-up Due</th>

                    </tr>

                </thead>

                <tbody>

                <?php while ($row = mysqli_fetch_assoc($missedResult)) { ?>

                    <tr>

                        <td class="fw-semibold"><?php echo htmlspecialchars($row["patient_name"]); ?></td>

                        <td><?php echo $row["visit_date"]; ?></td>

                        <td><?php echo $row["follow_up_due"]; ?></td>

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