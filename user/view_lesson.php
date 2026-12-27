<?php
require_once "usernav.php";
require_once "../Config/Connection/db_connect.php";


if (isset($_GET['id'])) {
    $course_id = $_GET['id'];

    // Validate course_id
    if (empty($course_id) || !is_numeric($course_id)) {
        die("Invalid course ID");
    }

    // Fetch course details
    $course_query = "SELECT * FROM courses WHERE course_id = :course_id";
    $course_stmt = $pdo->prepare($course_query);
    $course_stmt->execute([':course_id' => $course_id]);
    $course = $course_stmt->fetch(PDO::FETCH_ASSOC);

    if (!$course) {
        die("Course not found.");
    }

    // Fetch lessons associated with the course
    $lesson_query = "SELECT * FROM lessons WHERE course_id = :course_id";
    $lesson_stmt = $pdo->prepare($lesson_query);
    $lesson_stmt->execute([':course_id' => $course_id]);
    $lessons = $lesson_stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    die("Invalid request.");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Lessons</title>
    <link rel="stylesheet" href="styles.css"> <!-- Include your stylesheet -->
</head>

<body>
    <div class="page-heading header-text">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <span class="breadcrumb"><a href="#">Home</a> / <a href="courseview.php">Courses</a> / Lessons</span>
                    <h3><?php echo htmlspecialchars($course['course_name']); ?> - Lessons</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="section properties">
        <div class="container">
            <div class="row properties-box">
                <?php if (!empty($lessons)): ?>
                    <?php foreach ($lessons as $lesson): ?>
                        <div class="col-lg-4 col-md-6 align-self-center mb-30 properties-items">
                            <div class="item">
                                <h4><?php echo htmlspecialchars($lesson['lesson_title']); ?></h4>
                                <p><?php echo htmlspecialchars($lesson['lesson_content']); ?></p>
                                <video width="100%" controls>
                                    <source src="../Config/assets/videos/<?php echo htmlspecialchars($lesson['video_file']); ?>" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No lessons found for this course.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>

</html>
