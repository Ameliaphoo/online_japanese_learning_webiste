<?php
require_once "../Config/Connection/db_connect.php";

if (isset($_GET['id'])) {
    $lesson_id = $_GET['id'];

    // Validate lesson_id
    if (empty($lesson_id) || !is_numeric($lesson_id)) {
        die("Invalid lesson ID");
    }

    // Prepare the statement
    $query = "DELETE FROM lessons WHERE lesson_id = :lesson_id";
    $stmt = $pdo->prepare($query);

    // Bind the parameters
    $stmt->bindParam(':lesson_id', $lesson_id, PDO::PARAM_INT);

    try {
        // Execute the statement
        if ($stmt->execute()) {
            header("Location: lessonview.php?message=Lesson deleted successfully");
            exit();
        } else {
            echo "Failed to delete lesson.";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "Invalid request.";
}
?>
