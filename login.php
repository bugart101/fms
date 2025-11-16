<?php
session_start();
include 'server/db_connect.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {
    // ⚠️ If passwords are hashed, use password_verify instead of plain comparison
    if ($password === $user['password']) {
        // Save important session data
        $_SESSION['username']        = $user['username'];
        $_SESSION['role']            = $user['role'];
        $_SESSION['fullname']        = $user['fullname'];       // ✅ store fullname for requester
        $_SESSION['education_level'] = $user['education_Level']; // ✅ new
        $_SESSION['category']        = $user['category'];        // ✅ new
        $_SESSION['subcategory']    = $user['subcategory'];    // ✅ new

        // Redirect based on role
        switch ($user['role']) {
            case 'admin':
                header("Location: fmsadmin/index.php");
                break;
            case 'vp':
                header("Location: vp/index.php");
                break;
            case 'gso':
                header("Location: gso/index.php");
                break;
            case 'staff':
                header("Location: staff/index.php");
                break;
            case 'student':
                header("Location: student/index.php");
                break;
            case 'adviser':
                header("Location: adviser/index.php");
                break;
            default:
                echo "Unknown role.";
        }
        exit;
    } else {
        echo "Invalid password.";
    }
} else {
    echo "User not found.";
}
?>