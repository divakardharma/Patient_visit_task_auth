<?php

require_once "../config/db.php";


$limit = 5;
$page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;

if ($page < 1) {
    $page = 1;
}

$offset = ($page - 1) * $limit;

$search = isset($_GET["search"]) ? trim($_GET["search"]) : "";


require_once "../includes/header.php";


$sql = "SELECT v.visit_id, p.name AS patient_name, v.patient_id, v.visit_date, v.consultation_fee, v.lab_fee, v.follow_up_due,

            DATEDIFF( CURDATE(), v.visit_date ) AS days_since_visit,

            CASE
                WHEN v.follow_up_due < CURDATE()
                    THEN 'OVERDUE'

                WHEN v.follow_up_due BETWEEN
                     CURDATE()
                     AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
                    THEN 'UPCOMING'

                ELSE 'NOT DUE'
            END AS follow_up_status

        FROM visits v

        INNER JOIN patients p
        ON v.patient_id = p.patient_id

        WHERE p.name LIKE ?

        ORDER BY v.visit_date DESC

        LIMIT $limit OFFSET $offset";


   $stmt = mysqli_prepare($conn, $sql);

   $searchValue = "%" . $search . "%";

   mysqli_stmt_bind_param($stmt,"s", $searchValue );
   mysqli_stmt_execute($stmt);

   $result = mysqli_stmt_get_result($stmt);

  
     $countSql = "SELECT COUNT(*) AS total_visits FROM visits v INNER JOIN patients p ON v.patient_id = p.patient_id
                  WHERE p.name LIKE ?";

    $countStmt = mysqli_prepare( $conn, $countSql);
 
    mysqli_stmt_bind_param($countStmt,"s",$searchValue );
    mysqli_stmt_execute($countStmt);

    $countResult = mysqli_stmt_get_result($countStmt);
    $countRow = mysqli_fetch_assoc($countResult);
    
    $totalVisits = $countRow["total_visits"];

    $totalPages = ceil($totalVisits / $limit);

?>

<div class="d-flex align-items-center gap-2 mb-4">
    <div class="icon-circle bg-primary-subtle text-primary" style="width:50px;height:50px;">
        <i class="bi bi-calendar2-check-fill fs-4"></i>
    </div>
    <h2 class="fw-bold mb-0">Patient Visits</h2>
</div>

<div class="card border-0 shadow-sm hover-card">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

            <a href="add.php" class="btn btn-success rounded-pill px-4">
                <i class="bi bi-plus-circle-fill me-1"></i> Add Visit
            </a>

            <!-- <span class="text-muted small">
                <?php echo $totalVisits; ?> visit<?php echo $totalVisits != 1 ? 's' : ''; ?> found
            </span> -->

        </div>


        <form method="GET" class="row g-2 mb-3">

            <div class="col-md-8">
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search patient name"
                        value="<?php echo htmlspecialchars($search); ?>">
                </div>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100 rounded-pill">
                    Search
                </button>
            </div>

            <div class="col-md-2">
                <a href="list.php" class="btn btn-outline-secondary w-100 rounded-pill">
                    Clear
                </a>
            </div>

        </form>

        <div class="table-responsive">
            <table
                class="table table-hover align-middle w-100"
                style="table-layout: fixed;">

                <thead class="table-light">

                    <tr>

                        <th>Visit ID</th>

                        <th>Patient</th>

                        <th>Visit Date</th>

                        <th>Consultation</th>

                        <th>Lab Fee</th>

                        <th>Follow-up Due</th>

                        <th>Days Since Visit</th>

                        <th>Status</th>

                        <th>Action</th>

                    </tr>

                </thead>


                <tbody>

                <?php while ($row = mysqli_fetch_assoc($result)) {

                    $statusColor = match ($row["follow_up_status"]) {
                        "OVERDUE"  => "danger",
                        "UPCOMING" => "warning",
                        default    => "success",
                    };

                ?>

                    <tr>

                        <td>
                            <?php echo $row["visit_id"]; ?>
                        </td>


                        <td class="fw-semibold">
                            <?php echo htmlspecialchars($row["patient_name"]); ?>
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
                            <?php echo $row["days_since_visit"]; ?>
                        </td>


                        <td>
                            <span class="badge bg-<?php echo $statusColor; ?>-subtle text-<?php echo $statusColor; ?>-emphasis rounded-pill px-3">
                                <?php echo $row["follow_up_status"]; ?>
                            </span>
                        </td>

                        <td>
                           <a
                            href="patient_visits.php?patient_id=<?php echo $row['patient_id']; ?>"
                            class="btn btn-sm btn-primary rounded-pill">
                            <i class="bi bi-clock-history me-1"></i>History
                           </a>
                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>
        </div>

        <nav class="mt-4">

            <ul class="pagination justify-content-center">


                <!-- Previous -->
                <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                    <a class="page-link"  href="<?php echo ($page > 1)
            ? '?search=' . urlencode($search) . '&page=' . ($page - 1)
            : '#'; ?>">
                        Previous
                    </a>
                </li>


                <!-- Page Numbers -->
                <?php for ($i = 1; $i <= $totalPages; $i++) { ?>

                    <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                        <a class="page-link"   href="?search=<?php echo urlencode($search); ?>&page=<?php echo $i; ?>">
                        <?php echo $i; ?>
                        </a>
                    </li>

                <?php } ?>      


                <!-- Next -->
                <li class="page-item <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>">
                    <a class="page-link" href="<?php echo ($page < $totalPages)
            ? '?search=' . urlencode($search) . '&page=' . ($page + 1)
            : '#'; ?>">
                        Next
                     </a>
                </li>
            </ul>
        </nav>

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