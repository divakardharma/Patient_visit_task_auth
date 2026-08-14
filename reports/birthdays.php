<?php

require_once "../config/db.php";

require_once "../includes/header.php";





$birthdaySql = "SELECT patient_id, name, dob, TIMESTAMPDIFF(YEAR, dob, CURDATE()  ) AS current_age FROM patients
                WHERE
                    DATE_ADD( dob, INTERVAL TIMESTAMPDIFF( YEAR, dob, CURDATE() ) + 1 YEAR )
                    BETWEEN CURDATE() AND DATE_ADD(  CURDATE(), INTERVAL 30 DAY )
                ORDER BY dob";

$birthdayResult = mysqli_query( $conn,$birthdaySql);




$ageSql = "SELECT patient_id,  name, dob, TIMESTAMPDIFF(  YEAR,  dob,  CURDATE()) AS current_age,
           YEAR(CURDATE()) - YEAR(dob) AS age_this_year
           FROM patients
           WHERE
               YEAR(CURDATE()) - YEAR(dob) IN (40, 50, 60)
           ORDER BY dob";

$ageResult = mysqli_query( $conn, $ageSql);



?>

<div class="d-flex align-items-center gap-2 mb-4">
    <div class="icon-circle bg-primary-subtle text-primary" style="width:50px;height:50px;">
        <i class="bi bi-cake2-fill fs-4"></i>
    </div>
    <h2 class="fw-bold mb-0">Birthday Reports</h2>
</div>


<!-- NEXT 30 DAYS -->

<div class="card border-0 shadow-sm hover-card mb-4">

    <div class="card-header bg-white border-bottom fw-semibold d-flex align-items-center gap-2 text-primary">
        <i class="bi bi-balloon-fill"></i>
        Birthdays in Next 30 Days
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th>Patient ID</th>

                        <th>Name</th>

                        <th>Date of Birth</th>

                        <th>Current Age</th>

                    </tr>

                </thead>


                <tbody>

                <?php while (
                    $row = mysqli_fetch_assoc(
                        $birthdayResult
                    )
                ) { ?>

                    <tr>

                        <td><?php echo $row["patient_id"]; ?></td>

                        <td class="fw-semibold"><?php echo htmlspecialchars($row["name"]); ?></td>

                        <td><?php echo $row["dob"]; ?></td>

                        <td>
                            <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill px-3">
                                <?php echo $row["current_age"]; ?>
                            </span>
                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>
        </div>

    </div>

</div>



<!-- 40 / 50 / 60 -->

<div class="card border-0 shadow-sm hover-card mb-4">

    <div class="card-header bg-white border-bottom fw-semibold d-flex align-items-center gap-2 text-warning-emphasis">
        <!-- <i class="bi bi-trophy-fill"></i> -->
        Patients Turning 40 / 50 / 60 This Year
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">

                    <tr>

                        <th>Patient ID</th>

                        <th>Name</th>

                        <th>Date of Birth</th>

                        <th>Current Age</th>

                        <th>Age This Year</th>

                    </tr>

                </thead>


                <tbody>

                <?php while (
                    $row = mysqli_fetch_assoc(
                        $ageResult
                    )
                ) { ?>

                    <tr>

                        <td><?php echo $row["patient_id"]; ?></td>

                        <td class="fw-semibold"><?php echo htmlspecialchars($row["name"]); ?></td>

                        <td><?php echo $row["dob"]; ?></td>

                        <td><?php echo $row["current_age"]; ?></td>

                        <td>
                            <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3">
                                <?php echo $row["age_this_year"]; ?>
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