<?php

require_once "../config/db.php";
require_once "../includes/header.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $patient_id = $_POST["patient_id"];
    $visit_date = $_POST["visit_date"];
    $consultation_fee = $_POST["consultation_fee"];
    $lab_fee = $_POST["lab_fee"];

    $sql = "INSERT INTO visits( patient_id, visit_date, consultation_fee, lab_fee, follow_up_due ) VALUES(  ?,?,?,?,DATE_ADD(?, INTERVAL 7 DAY))";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "isdds", $patient_id, $visit_date, $consultation_fee, $lab_fee, $visit_date );

    mysqli_stmt_execute($stmt);

    header("Location: list.php");
    exit();
}

?>

<div class="row justify-content-center">

    <div class="col-lg-7">

        <div class="card border-0 shadow-sm hover-card">

            <div class="card-body d-flex align-items-center gap-3 border-bottom">

                <span class="icon-circle bg-success-subtle text-success-emphasis" style="width:60px;height:60px;">
                    <i class="bi bi-calendar2-plus-fill fs-4"></i>
                </span>

                <div>
                    <h4 class="mb-0 fw-semibold">Add Patient Visit</h4>
                    <!-- <small class="text-muted">Log a new visit — follow-up auto-set to +7 days</small> -->
                </div>

            </div>

            <div class="card-body">

                <form action="add.php" method="POST">

                    <div class="row g-3">

                        <!-- Patient -->

                        <div class="col-12">

                            <label class="form-label text-muted small">
                                <i class="bi bi-person me-1"></i>Patient
                            </label>

                            <select
                                name="patient_id"
                                class="form-select"
                                required>

                                <option value=""> Select Patient </option>

                                <?php

                                $sql = "SELECT patient_id, name FROM patients ORDER BY name";

                                $result = mysqli_query($conn, $sql);

                                while ($row = mysqli_fetch_assoc($result)) {

                                ?>

                                    <option value="<?php echo $row['patient_id']; ?>">

                                        <?php echo htmlspecialchars($row['name']); ?>

                                    </option>

                                <?php } ?>

                            </select>

                        </div>


                        <!-- Visit Date -->

                        <div class="col-md-6">

                            <label class="form-label text-muted small">
                                <i class="bi bi-calendar-event me-1"></i>Visit Date
                            </label>

                            <input
                                type="date"
                                name="visit_date"
                                class="form-control"
                                required>

                        </div>


                        <!-- Consultation Fee -->

                        <div class="col-md-6">

                            <label class="form-label text-muted small">
                                <i class="bi bi-cash-coin me-1"></i>Consultation Fee (₹)
                            </label>

                            <input
                                type="number"
                                name="consultation_fee"
                                class="form-control"
                                step="0.01"
                                required>

                        </div>


                        <!-- Lab Fee -->

                        <div class="col-md-6">

                            <label class="form-label text-muted small">
                                <i class="bi bi-flask me-1"></i>Lab Fee (₹)
                            </label>

                            <input
                                type="number"
                                name="lab_fee"
                                class="form-control"
                                step="0.01"
                                value="0">

                        </div>

                    </div>


                    <div class="d-flex gap-2 mt-4">

                        <button
                            type="submit"
                            class="btn btn-success rounded-pill px-4">

                            <i class="bi bi-check-circle me-1"></i> Save Visit

                        </button>

                         <a
                            href="list.php"
                            class="btn btn-outline-secondary rounded-pill px-4">

                            <i class="bi bi-x-circle me-1"></i> Back

                        </a>

                    </div>

                </form>

            </div>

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