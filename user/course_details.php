<?php 
require_once "usernav.php";
require_once "../Config/Connection/db_connect.php";


if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}

$course_id = intval($_GET['id']);
$user_id = $_SESSION['user_id']; // Assuming user ID is stored in session

// Fetch course details
try {
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE course_id = :id");
    $stmt->bindParam(':id', $course_id, PDO::PARAM_INT);
    $stmt->execute();
    $course = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error fetching course details: " . $e->getMessage();
    exit;
}

if (!$course) {
    echo "Course not found.";
    exit;
}

// Check if user has already purchased this course
$purchased = false;
try {
    $stmt = $pdo->prepare("SELECT * FROM purchases WHERE user_id = :user_id AND course_id = :course_id");
    $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
    $stmt->bindParam(':course_id', $course_id, PDO::PARAM_INT);
    $stmt->execute();
    if ($stmt->rowCount() > 0) {
        $purchased = true;
    }
} catch (PDOException $e) {
    echo "Error checking purchase status: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Details</title>
</head>
<body>
    <header>
        <!-- Include your navigation menu here -->
    </header>
    
    <main>
        <div class="course-details">
            <img src="../Config/assets/images/<?php echo htmlspecialchars($course['course_photo']); ?>" alt="Course Photo">
            <h1><?php echo htmlspecialchars($course['course_name']); ?></h1>
            <p><?php echo htmlspecialchars($course['description']); ?></p>
            <p>Level: <?php echo htmlspecialchars($course['level']); ?></p>
            <p>Price: ks<?php echo number_format($course['price']); ?></p>
            
            <?php if ($purchased): ?>
                <a href="view_lessons.php?id=<?php echo htmlspecialchars($course['course_id']); ?>" class="btn">View the Lessons</a>
            <?php else: ?>
                <a href="purchase.php?id=<?php echo htmlspecialchars($course['course_id']); ?>" class="btn">Buy the Course</a>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>
