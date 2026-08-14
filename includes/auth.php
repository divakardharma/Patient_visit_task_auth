<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["user_id"])) {
    header("Location: /Patient_visit_task_auth/index.php");
    exit();
}

function requireRole($role)
{
    if (!isset($_SESSION["role"]) || $_SESSION["role"] !== $role) {

        echo '
        <div style="
            margin: 30px auto;
            max-width: 500px;
            padding: 15px;
            background-color: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
            border-radius: 8px;
            text-align: center;
        ">
            Only admin users can edit patients.
        </div>
        ';

        exit();
    }
}