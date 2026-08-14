<?php


require_once "../config/db.php";
require_once "../includes/auth.php";

requireRole("admin");

$id = $_GET["id"];

/* -----------------------------
   UPDATE PATIENT
----------------------------- */

$dobError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $dob = $_POST["dob"];
    $join_date = $_POST["join_date"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];


    // -------------------------------------
    $checkSql = "SELECT ? <= CURDATE() AS valid_dob";

    $checkStmt = mysqli_prepare($conn, $checkSql);

    mysqli_stmt_bind_param($checkStmt, "s", $dob );
    mysqli_stmt_execute($checkStmt);

    $checkResult = mysqli_stmt_get_result($checkStmt);
    $checkRow = mysqli_fetch_assoc($checkResult);

    if ($checkRow["valid_dob"] == 0) {
        $dobError = "DOB cannot be a future date.";
     } else {

        $sql = "UPDATE patients SET name = ?, dob = ?,  join_date = ?, phone = ?, address = ? WHERE patient_id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "sssssi",
            $name,
            $dob,
            $join_date,
            $phone,
            $address,
            $id
        );

        mysqli_stmt_execute($stmt);

        header("Location: list.php");
        exit();
    }
}
require_once "../includes/header.php";
/* -----------------------------
   FETCH EXISTING PATIENT
----------------------------- */

     $sql = "SELECT * FROM patients  WHERE patient_id = ?";
     $stmt = mysqli_prepare($conn, $sql);
     mysqli_stmt_bind_param( $stmt,"i", $id );
     mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $patient = mysqli_fetch_assoc($result);

?>

<div class="row justify-content-center">

    <div class="col-lg-7">

        <div class="card border-0 shadow-sm hover-card">

            <div class="card-body d-flex align-items-center gap-3 border-bottom">

                <span class="icon-circle bg-warning-subtle text-warning-emphasis" style="width:60px;height:60px;">
                    <span class="fs-4 fw-bold">
                        <?php echo strtoupper(substr($patient["name"], 0, 1)); ?>
                    </span>
                </span>

                <div>
                    <h4 class="mb-0 fw-semibold">Edit Patient</h4>
                    <small class="text-muted">Patient ID #<?php echo $patient["patient_id"]; ?></small>
                </div>

            </div>

            <div class="card-body">

                <form
                    action="edit.php?id=<?php echo $patient['patient_id']; ?>"
                    method="POST">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label text-muted small">
                                <i class="bi bi-person me-1"></i>Patient Name
                            </label>
                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="<?php echo htmlspecialchars($patient['name']); ?>"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted small">
                                <i class="bi bi-telephone me-1"></i>Phone
                            </label>
                            <input
                                type="text"
                                name="phone"
                                class="form-control"
                                value="<?php echo htmlspecialchars($patient['phone']); ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted small">
                                <i class="bi bi-cake2 me-1"></i>Date of Birth
                            </label>

                            <input type="date"  name="dob"  class="form-control <?php echo $dobError ? 'is-invalid' : ''; ?>" 
                             value="<?php echo $dob ?? $patient['dob']; ?>"  required>

                            <?php if ($dobError) { ?> 
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-circle me-1"></i><?php echo $dobError; ?> 
                                </div>
                            <?php } ?>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-muted small">
                                <i class="bi bi-calendar-check me-1"></i>Join Date
                            </label>
                            <input
                                type="date"
                                name="join_date"
                                class="form-control"
                                value="<?php echo $patient['join_date']; ?>"
                                required>
                        </div>

                        <div class="col-12">
                            <label class="form-label text-muted small">
                                <i class="bi bi-geo-alt me-1"></i>Address
                            </label>
                            <textarea
                                name="address"
                                rows="3"
                                class="form-control"><?php echo htmlspecialchars($patient['address']); ?></textarea>
                        </div>

                    </div>

                    <div class="d-flex gap-2 mt-4">

                        <button type="submit" class="btn btn-warning rounded-pill px-4">
                            <i class="bi bi-check-circle me-1"></i> Update Patient
                        </button>

                        <a href="list.php" class="btn btn-outline-secondary rounded-pill px-4   ">
                            <i class="bi bi-x-circle me-1"></i> Cancel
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