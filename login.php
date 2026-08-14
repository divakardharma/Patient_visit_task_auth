<?php

session_start();

require_once "config/db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $sql = "SELECT user_id, username, password, role FROM users  WHERE username = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param( $stmt, "s", $username );

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user["password"])) {

        $_SESSION["user_id"] = $user["user_id"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["role"] = $user["role"];

        header("Location: index.php");
        exit();

    } else {

        $error = "Invalid username or password.";

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login - Healthcare System</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
        rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
            min-height: 100vh;
        }
        .icon-circle {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

     
    </style>

</head>

<body class="d-flex align-items-center">

<div class="container">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card border-0 shadow-lg hover-card rounded-4">

                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">

                        <span class="icon-circle bg-primary-subtle text-primary mx-auto mb-3">
                            <i class="bi bi-heart-pulse-fill fs-2"></i>
                        </span>

                        <h3 class="fw-bold mb-1">Healthcare System</h3>
                        

                    </div>

                    <?php if ($error) { ?>

                        <div class="alert alert-danger d-flex align-items-center gap-2 py-2">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <span><?php echo $error; ?></span>
                        </div>

                    <?php } ?>

                    <form method="POST" action="login.php">

                        <div class="mb-3">

                            <label class="form-label text-muted small">
                                <i class="bi bi-person me-1"></i>Username
                            </label>

                            <input
                                type="text"
                                name="username"
                                class="form-control"
                                required
                                autofocus>

                        </div>


                        <div class="mb-4">

                            <label class="form-label text-muted small">
                                <i class="bi bi-lock me-1"></i>Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required>

                        </div>


                        <button
                            type="submit"
                            class="btn btn-primary w-100 rounded-pill py-2">

                            <i class="bi bi-box-arrow-in-right me-1"></i> Login

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>