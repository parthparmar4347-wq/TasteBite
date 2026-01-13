<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first = trim($_POST['firstName'] ?? '');
    $last  = trim($_POST['lastName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $skill = $_POST['skill'] ?? '';
    $diet  = $_POST['diet'] ?? '';

    if ($first && $last && $email && $pass) {
        $check = $mysqli->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            header("Location: signup.html?error=exists");
            exit;
        }

        $hash = password_hash($pass, PASSWORD_BCRYPT);
        $stmt = $mysqli->prepare("INSERT INTO users(first_name,last_name,email,password_hash,cooking_skill,dietary_preferences) VALUES(?,?,?,?,?,?)");
        $stmt->bind_param("ssssss", $first, $last, $email, $hash, $skill, $diet);

        if ($stmt->execute()) {
            $_SESSION['user_id'] = $stmt->insert_id;
            $_SESSION['user_name'] = $first;
            header("Location: r2.php");
            exit;
        } else {
            header("Location: signup.html?error=failed");
            exit;
        }
    } else {
        header("Location: signup.html?error=missing");
        exit;
    }
}
?>
