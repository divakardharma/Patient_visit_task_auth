<?php

require_once "../config/db.php";

require_once "../includes/header.php";

$patient_id = $_GET['patient_id'];


$sql = "SELECT p.patient_id, p.name,
            COUNT(v.visit_id) AS total_visits,
            MIN(v.visit_date) AS first_visit,
            MAX(v.visit_date) AS last_visit,
            DATEDIFF( MAX(v.visit_date),  MIN(v.visit_date)  ) AS days_between_visits
        FROM patients p

        LEFT JOIN visits v
        ON p.patient_id = v.patient_id
        WHERE p.patient_id = ?

        GROUP BY p.patient_id, p.name";


       $stmt = mysqli_prepare($conn, $sql);
       mysqli_stmt_bind_param( $stmt, "i", $patient_id );
       mysqli_stmt_execute($stmt);

      $result = mysqli_stmt_get_result($stmt);
      $patient = mysqli_fetch_assoc($result);




$sql = "SELECT v.visit_id, v.visit_date, v.consultation_fee, v.lab_fee, v.follow_up_due,
            DATEDIFF(CURDATE(),  v.visit_date ) AS days_since_visit
        FROM visits v

        WHERE v.patient_id = ?

        ORDER BY v.visit_date DESC";


       $stmt = mysqli_prepare($conn, $sql);
       mysqli_stmt_bind_param( $stmt,"i",  $patient_id );
       mysqli_stmt_execute($stmt);
       $visitResult = mysqli_stmt_get_result($stmt);

?>

<div class="row justify-content-center">

    <div class="col-lg-9">

        <!-- Patient Summary -->

        <div class="card border-0 shadow-sm hover-card mb-4">

            <div class="card-body d-flex align-items-center gap-3 border-bottom pb-3">

                <span class="icon-circle bg-primary-subtle text-primary" style="width:60px;height:60px;">
                    <span class="fs-4 fw-bold">
                        <?php echo strtoupper(substr($patient["name"], 0, 1)); ?>
                    </span>
                </span>

                <div>
                    <h4 class="mb-0 fw-semibold"><?php echo htmlspecialchars($patient["name"]); ?> - Visit History</h4>
                    <small class="text-muted">Patient ID #<?php echo $patient["patient_id"]; ?></small>
                </div>

            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-6 col-md-3">
                        <div class="text-muted small">Total Visits</div>
                        <div class="fs-5 fw-semibold">
                            <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill px-3">
                                <?php echo $patient["total_visits"]; ?>
                            </span>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="text-muted small">First Visit</div>
                        <div class="fw-semibold">
                            <?php echo $patient["first_visit"] ?? "No visits"; ?>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="text-muted small">Last Visit</div>
                        <div class="fw-semibold">
                            <?php echo $patient["last_visit"] ?? "No visits"; ?>
                        </div>
                    </div>

                    <div class="col-6 col-md-3">
                        <div class="text-muted small">Days Between First &amp; Last</div>
                        <div class="fw-semibold">
                            <?php echo $patient["days_between_visits"] ?? "N/A"; ?>
                        </div>
                    </div>

                </div>

            </div>

        </div>



        <!-- Visit History -->

        <div class="card border-0 shadow-sm hover-card">

            <div class="card-header bg-white border-bottom fw-semibold d-flex align-items-center gap-2 text-success">
                <i class="bi bi-clock-history"></i>
                Visit History
            </div>


            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">

                            <tr>

                                <th>Visit ID</th>

                                <th>Visit Date</th>

                                <th>Consultation Fee</th>

                                <th>Lab Fee</th>

                                <th>Follow-up Due</th>

                                <th>Days Since Visit</th>

                            </tr>

                        </thead>


                        <tbody>


                        <?php while ($row = mysqli_fetch_assoc($visitResult)) { ?>

                            <tr>

                                <td>
                                    <?php echo $row["visit_id"]; ?>
                                </td>


                                <td>
                                    <?php echo $row["visit_date"]; ?>
                                </td>


                                <td>
                                    ₹<?php echo $row["consultation_fee"]; ?>
                                </td>


                                <td>
                                    ₹<?php echo $row["lab_fee"]; ?>
                                </td>


                                <td>
                                    <?php echo $row["follow_up_due"]; ?>
                                </td>


                                <td>
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill px-3">
                                        <?php echo $row["days_since_visit"]; ?>
                                    </span>
                                </td>

                            </tr>

                        <?php } ?>


                        </tbody>

                    </table>
                </div>

            </div>

        </div>


        <div class="mt-4">
            <a href="../visits/list.php" class="btn btn-outline-secondary rounded-pill px-4">
                <i class="bi bi-arrow-left me-1"></i> Back to Patient Visits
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