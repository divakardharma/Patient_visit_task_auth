<?php

require_once "../config/db.php";

require_once "../includes/header.php";

$sql = "SELECT p.patient_id, p.name,
        TIMESTAMPDIFF( YEAR, p.dob, CURDATE() ) AS age,

        COUNT(v.visit_id) AS total_visits,
        MAX(v.visit_date) AS last_visit,

        DATEDIFF( CURDATE(), MAX(v.visit_date)) AS days_since_last_visit,

        MAX(v.follow_up_due) AS next_follow_up

        FROM patients p

        LEFT JOIN visits v
        ON p.patient_id = v.patient_id

        GROUP BY p.patient_id, p.name, p.dob
        ORDER BY p.name";


$result = mysqli_query($conn, $sql);




$inactiveSql = "SELECT
                    p.patient_id,
                    p.name,
                    MAX(v.visit_date) AS last_visit,
                    DATEDIFF(CURDATE(), MAX(v.visit_date)) AS days_inactive
                FROM patients p
                LEFT JOIN visits v ON p.patient_id = v.patient_id
                GROUP BY p.patient_id, p.name
                HAVING days_inactive >= 180 OR days_inactive IS NULL";

$inactiveResult = mysqli_query($conn, $inactiveSql);


$noVisitSql = "SELECT
                    p.patient_id,
                    p.name,
                    p.join_date
                FROM patients p
                LEFT JOIN visits v ON p.patient_id = v.patient_id
                WHERE v.visit_id IS NULL";

$noVisitResult = mysqli_query($conn, $noVisitSql);

?>

<div class="d-flex align-items-center gap-2 mb-4">
    <div class="icon-circle bg-primary-subtle text-primary" style="width:50px;height:50px;">
        <i class="bi bi-clipboard-data-fill fs-4"></i>
    </div>
    <h2 class="fw-bold mb-0">Healthcare Summary</h2>
</div>


<div class="card border-0 shadow-sm hover-card mb-4">

    <div class="card-header bg-white border-bottom fw-semibold d-flex align-items-center gap-2">
        <i class="bi bi-people-fill text-primary"></i>
        All Patients Overview
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>
                        <th>Patient</th>
                        <th>Age</th>
                        <th>Total Visits</th>
                        <th>Last Visit</th>
                        <th>Days Since Last Visit</th>
                        <th>Next Follow-up</th>
                    </tr>

                </thead>


                <tbody>


                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td class="fw-semibold"><?php echo htmlspecialchars($row["name"]); ?></td>

                        <td><?php echo $row["age"]; ?></td>

                        <td>
                            <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill px-3">
                                <?php echo $row["total_visits"]; ?>
                            </span>
                        </td>

                        <td><?php echo $row["last_visit"] ?? "No visits"; ?></td>

                        <td><?php echo $row["days_since_last_visit"] ?? "N/A"; ?></td>

                        <td><?php echo $row["next_follow_up"] ?? "No follow-up"; ?></td>

                    </tr>

                <?php } ?>


                </tbody>

            </table>
        </div>

    </div>

</div>


<!-- INACTIVE 180+ DAYS -->
<div class="card border-0 shadow-sm hover-card mb-4">

    <div class="card-header bg-white border-bottom fw-semibold d-flex align-items-center gap-2 text-danger">
        <i class="bi bi-exclamation-triangle-fill"></i>
        Patients Inactive 180+ Days
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Patient</th>
                        <th>Last Visit</th>
                        <th>Days Inactive</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($inactiveResult)) { ?>
                    <tr>
                        <td class="fw-semibold"><?php echo htmlspecialchars($row["name"]); ?></td>
                        <td><?php echo $row["last_visit"] ?? "No visits"; ?></td>
                        <td>
                            <span class="badge bg-danger-subtle text-danger-emphasis rounded-pill px-3">
                                <?php echo $row["days_inactive"] ?? "N/A"; ?>
                            </span>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>

    </div>

</div>


<!-- PATIENTS WITH NO VISITS -->
<div class="card border-0 shadow-sm hover-card mb-4">

    <div class="card-header bg-white border-bottom fw-semibold d-flex align-items-center gap-2 text-secondary">
        <i class="bi bi-person-x-fill"></i>
        Patients With No Visits
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Patient</th>
                        <th>Join Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($noVisitResult)) { ?>
                    <tr>
                        <td class="fw-semibold"><?php echo htmlspecialchars($row["name"]); ?></td>
                        <td><?php echo $row["join_date"]; ?></td>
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