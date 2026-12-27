<?php
require_once "../Config/Connection/db_connect.php";
session_start();

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course_id = intval($_POST['course_id']);
    $course_name = $_POST['course_name'];
    $course_price = $_POST['course_price'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $payment_method = $_POST['payment_method'];
    $user_id = $_SESSION['user_id']; // Assuming user ID is stored in session

    try {
        // Insert purchase details into the database
        $stmt = $pdo->prepare("INSERT INTO purchases (user_id, course_id,payment_method) VALUES (:user_id, :course_id, :payment_method)");
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindParam(':course_id', $course_id, PDO::PARAM_INT);
        $stmt->bindParam(':payment_method', $payment_method);
        $stmt->execute();

        // Redirect to purchase.php with success status
        header("Location: courses.php");
        exit;
    } catch (PDOException $e) {
        echo "Error processing purchase: " . $e->getMessage();
    }
} else {
    echo "Invalid request method.";
}
?>
