<?php
require_once "../Config/Connection/db_connect.php";

if (isset($_GET['id'])) {
    $user_id = intval($_GET['id']);

    try {
        $query = "DELETE FROM users WHERE user_id = :user_id";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();

        // Redirect back to the user view page after deletion
        header("Location: userview.php");
        exit();
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    // Redirect if no ID is provided
    header("Location: userview.php");
    exit();
}
?>
