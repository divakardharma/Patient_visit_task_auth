<?php

require_once "../config/db.php";
require_once "../includes/auth.php";

$limit = 5;

$page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;

if ($page < 1) {
    $page = 1;
}

$offset = ($page - 1) * $limit;    
 
$search = isset($_GET["search"]) ? trim($_GET["search"]) : "";


// -----------   DELETE PATIENT------------------ 


if (isset($_GET["delete"])) {

    // requireRole("admin");
    $deleteId = $_GET["delete"];

    $sql1 = "DELETE FROM visits WHERE patient_id = ?";
    $stmt1 = mysqli_prepare($conn, $sql1);
    mysqli_stmt_bind_param($stmt1, "i", $deleteId);
    mysqli_stmt_execute($stmt1);

    $sql2 = "DELETE FROM patients WHERE patient_id = ?";
    $stmt2 = mysqli_prepare($conn, $sql2);
    mysqli_stmt_bind_param($stmt2, "i", $deleteId);
    mysqli_stmt_execute($stmt2);

    header("Location: list.php");
    exit();
}




require_once "../includes/header.php";

// ----------------------------------------------------------------------------------------------------------

$sql = "SELECT p.patient_id, p.name, p.dob, p.join_date,
            YEAR(p.join_date) AS join_year,
            MONTH(p.join_date) AS join_month,
            DAY(p.join_date) AS join_day,
            
            TIMESTAMPDIFF(  YEAR, p.dob, CURDATE() ) AS age_years,

            TIMESTAMPDIFF( MONTH, p.dob, CURDATE()) % 12 AS age_months,

            COUNT(v.visit_id) AS total_visits

        FROM patients p

        LEFT JOIN visits v
        ON p.patient_id = v.patient_id

        WHERE p.name LIKE ?

        GROUP BY p.patient_id, p.name, p.dob, p.join_date

        ORDER BY p.patient_id DESC

        LIMIT $limit OFFSET $offset";

    $stmt = mysqli_prepare($conn, $sql);

    $searchValue = "%" . $search . "%";
    mysqli_stmt_bind_param( $stmt, "s", $searchValue );
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);


// ------------Pagination---------------------------------------------------------------------------------------------------------------------------


    $countSql = "SELECT COUNT(*) AS total_patients FROM patients WHERE name LIKE ?";

    $countStmt = mysqli_prepare($conn, $countSql);
    mysqli_stmt_bind_param( $countStmt, "s", $searchValue);

    mysqli_stmt_execute($countStmt);

    $countResult = mysqli_stmt_get_result($countStmt);

    $countRow = mysqli_fetch_assoc($countResult);

    $totalPatients = $countRow["total_patients"];

    $totalPages = ceil($totalPatients / $limit);

?>

<div class="d-flex align-items-center gap-2 mb-4">
    <div class="icon-circle bg-primary-subtle text-primary" style="width:50px;height:50px;">
        <i class="bi bi-people-fill fs-4"></i>
    </div>
    <h2 class="fw-bold mb-0">Patient List</h2>
</div>

<div class="card border-0 shadow-sm hover-card">

    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

            <a href="add.php" class="btn btn-success rounded-pill px-4">
                <i class="bi bi-person-plus-fill me-1"></i> Add Patient
            </a>
<!-- 
            <span class="text-muted small">
                <?php echo $totalPatients; ?> patient<?php echo $totalPatients != 1 ? 's' : ''; ?> found
            </span> -->

        </div>


        <form method="GET" class="row g-2 mb-3">

            <!-------------------- //search box -->

            <div class="col-md-8">
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control" placeholder="Search patient name" value="<?php echo htmlspecialchars($search); ?>">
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
            <table class="table table-hover align-middle w-100" style="table-layout: fixed;">

                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>DOB</th>
                        <th>Age</th>
                        <th>Join Date</th>
                        <th>Total Visits</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>

                        <td><?php echo $row["patient_id"]; ?></td>

                        <td class="fw-semibold"><?php echo htmlspecialchars($row["name"]); ?></td>

                        <td><?php echo $row["dob"]; ?></td>

                        <td>
                            <span class="badge bg-info-subtle text-info-emphasis rounded-pill px-3">
                                <?php echo $row["age_years"] . "y " . $row["age_months"] . "m"; ?>
                            </span>
                        </td>

                        <td>
                            <?php
                                echo $row["join_year"] . "-"
                                    . str_pad($row["join_month"], 2, '0', STR_PAD_LEFT) . "-"
                                    . str_pad($row["join_day"], 2, '0', STR_PAD_LEFT);
                            ?>
                        </td>

                        <td>
                            <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill px-3">
                                <?php echo $row["total_visits"]; ?>
                            </span>
                        </td>

                        <td class="text-center">

                            <a href="view.php?id=<?php echo $row['patient_id']; ?>" class="btn btn-sm btn-primary rounded-pill">
                                <i class="bi bi-eye"></i>
                            </a>

                            <a href="edit.php?id=<?php echo $row['patient_id']; ?>" class="btn btn-sm btn-warning rounded-pill">
                                <i class="bi bi-pencil"></i>
                            </a>

                          <?php if ($_SESSION["role"] === "admin") { ?>

                            <a href="list.php?delete=<?php echo $row['patient_id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill"
                               onclick="return confirm('Delete this patient? This cannot be undone.');"> <i class="bi bi-trash"></i>
                            </a>     <?php
                            
                            } ?>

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

                    <a class="page-link" href="<?php echo ($page > 1) ? '?search=' . urlencode($search) . '&page=' . ($page - 1) : '#'; ?>">
                        Previous </a>
                </li>


                <!-- Page Numbers -->

                <?php for ($i = 1; $i <= $totalPages; $i++) { ?>

                    <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                        <a class="page-link" href="?search=<?php echo urlencode($search); ?>&page=<?php echo $i; ?>">

                            <?php echo $i; ?>   </a>
                    </li>

                <?php } ?>


                <!-- Next -->

                <li class="page-item <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>">

                    <a class="page-link" href="<?php echo ($page < $totalPages) ? '?search=' . urlencode($search) . '&page=' . ($page + 1) : '#'; ?>">
                        Next </a>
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