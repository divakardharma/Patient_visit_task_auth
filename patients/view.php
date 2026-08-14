<?php

require_once "../config/db.php";
require_once "../includes/header.php";



$id = $_GET["id"];


$sql = "SELECT  p.patient_id, p.name, p.dob, p.join_date, p.phone, p.address,

            TIMESTAMPDIFF(  YEAR,  p.dob,  CURDATE() ) AS age_years,

            TIMESTAMPDIFF( MONTH, p.dob, CURDATE() ) % 12 AS age_months,

            COUNT(v.visit_id) AS total_visits,

            MAX(v.visit_date) AS last_visit,

            DATEDIFF( CURDATE(), MAX(v.visit_date) ) AS days_since_last_visit,

            MAX(v.follow_up_due) AS next_follow_up,

            CASE
                WHEN MAX(v.follow_up_due) < CURDATE()
                    THEN 'OVERDUE'

                WHEN MAX(v.follow_up_due) BETWEEN
                     CURDATE()
                     AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                    THEN 'UPCOMING'

                ELSE 'NOT DUE'
            END AS follow_up_status

        FROM patients p

        LEFT JOIN visits v
        ON p.patient_id = v.patient_id

        WHERE p.patient_id = ?

        GROUP BY
            p.patient_id,
            p.name,
            p.dob,
            p.join_date,
            p.phone,
            p.address";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param( $stmt, "i", $id );
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $patient = mysqli_fetch_assoc($result);




       $statusColor = match ($patient["follow_up_status"]) {
       "OVERDUE"  => "danger",
       "UPCOMING" => "warning",
       default    => "success",
     };

      $statusIcon = match ($patient["follow_up_status"]) {
      "OVERDUE"  => "bi-exclamation-triangle-fill",
      "UPCOMING" => "bi-hourglass-split",
      default    => "bi-check-circle-fill",
     };

?>

<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="card border-0 shadow-sm hover-card mb-4">

            <div class="card-body d-flex align-items-center gap-3">

                <span class="icon-circle bg-primary-subtle text-primary" style="width:60px;height:60px;">
                    <span class="fs-4 fw-bold">
                        <?php echo strtoupper(substr($patient["name"], 0, 1)); ?>
                    </span>
                </span>

                <div>
                    <h4 class="mb-0 fw-semibold"><?php echo htmlspecialchars($patient["name"]); ?></h4>
                    <small class="text-muted">Patient ID #<?php echo $patient["patient_id"]; ?></small>
                </div>

                <span class="badge bg-<?php echo $statusColor; ?>-subtle text-<?php echo $statusColor; ?>-emphasis ms-auto rounded-pill px-3 py-2 d-flex align-items-center gap-1">
                    <i class="bi <?php echo $statusIcon; ?>"></i>
                    <?php echo $patient["follow_up_status"]; ?>
                </span>

            </div>

        </div>

        <div class="row g-4">

            <div class="col-md-6">

                <div class="card border-0 shadow-sm h-100 hover-card">

                    <div class="card-header bg-white border-bottom fw-semibold d-flex align-items-center gap-2">
                        <i class="bi bi-person-vcard text-primary"></i>
                        Personal Details
                    </div>

                    <ul class="list-group list-group-flush">

                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Date of Birth</span>
                            <span><?php echo $patient["dob"]; ?></span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Age</span>
                            <span><?php echo $patient["age_years"] . " yrs " . $patient["age_months"] . " mo"; ?></span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Join Date</span>
                            <span><?php echo $patient["join_date"]; ?></span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Phone</span>
                            <span><?php echo htmlspecialchars($patient["phone"]); ?></span>
                        </li>

                        <li class="list-group-item">
                            <span class="text-muted d-block mb-1">Address</span>
                            <span><?php echo htmlspecialchars($patient["address"]); ?></span>
                        </li>

                    </ul>

                </div>

            </div>

            <div class="col-md-6">

                <div class="card border-0 shadow-sm h-100 hover-card">

                    <div class="card-header bg-white border-bottom fw-semibold d-flex align-items-center gap-2">
                        <i class="bi bi-calendar2-week text-success"></i>
                        Visit Summary
                    </div>

                    <ul class="list-group list-group-flush">

                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Total Visits</span>
                            <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill px-3">
                                <?php echo $patient["total_visits"]; ?>
                            </span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Last Visit</span>
                            <span><?php echo $patient["last_visit"] ?? "No visits"; ?></span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Days Since Last Visit</span>
                            <span><?php echo $patient["days_since_last_visit"] ?? "N/A"; ?></span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Next Follow-up</span>
                            <span><?php echo $patient["next_follow_up"] ?? "No follow-up"; ?></span>
                        </li>

                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span class="text-muted">Follow-up Status</span>
                            <span class="badge bg-<?php echo $statusColor; ?>-subtle text-<?php echo $statusColor; ?>-emphasis rounded-pill px-3">
                                <?php echo $patient["follow_up_status"]; ?>
                            </span>
                        </li>

                    </ul>

                </div>

            </div>

        </div>

        <div class="mt-4 d-flex gap-2">
            <a href="list.php" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="bi bi-arrow-left me-1"></i> Back to Patients
            </a>
            <a href="edit.php?id=<?php echo $patient['patient_id']; ?>" class="btn btn-warning rounded-pill px-4">
                <i class="bi bi-pencil-square me-1"></i> Edit Patient
            </a>
        </div>

    </div>

</div>

<style>
    .icon-circle {
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

</style>

<?php

require_once "../includes/footer.php";

?>