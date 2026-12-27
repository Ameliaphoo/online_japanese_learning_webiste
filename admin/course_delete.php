<?php
require_once "../Config/Connection/db_connect.php";

if (isset($_GET['id'])) {
    $course_id = $_GET['id'];

    // Validate course_id
    if (empty($course_id) || !is_numeric($course_id)) {
        die("Invalid course ID");
    }

    // Prepare the statement
    $query = "DELETE FROM courses WHERE course_id = :course_id";
    $stmt = $pdo->prepare($query);

    // Bind the parameters
    $stmt->bindParam(':course_id', $course_id, PDO::PARAM_INT);

    try {
        // Execute the statement
        if ($stmt->execute()) {
            header("Location: courseview.php?message=Course deleted successfully");
            exit();
        } else {
            echo "Failed to delete course.";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Invalid request.";
}
?>
