<?php 
require_once "usernav.php";
require_once "../Config/Connection/db_connect.php";


try {
    $stmt = $pdo->query("SELECT course_id, course_name, description, level, price, course_photo FROM courses");
    $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error fetching courses: " . $e->getMessage();
}

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Courses</title>
    <link rel="stylesheet" href="styles.css"> <!-- Include your stylesheet -->
</head>

<body>
    <div class="page-heading header-text">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <span class="breadcrumb"><a href="#">Home</a> / Courses</span>
                    <h3>Courses</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="section properties">
        <div class="container">
            <div class="row properties-box">
                <?php if (!empty($courses)): ?>
                    <?php foreach ($courses as $course): ?>
                        <div class="col-lg-4 col-md-6 align-self-center mb-30 properties-items">
                            <div class="item">
                                <a href="property-details.html">
                                    <img src="../Config/assets/images/<?php echo htmlspecialchars($course['course_photo']); ?>" alt="Course Photo">
                                </a>
                                <span class="category"><?php echo htmlspecialchars($course['level']); ?></span>
                                <h6>ks<?php echo number_format($course['price']); ?></h6>
                                <h4>
                                    <a href="course_details.php?id=<?php echo htmlspecialchars($course['course_id']); ?>"><?php echo htmlspecialchars($course['course_name']); ?></a>
                                </h4>
                                <ul>
                                    <li> <span><?php echo htmlspecialchars($course['description']); ?></span></li>
                                </ul>
                                <div class="main-button">
                                    <?php if ($user_id): ?>
                                        <?php
                                        // Check if user has purchased this course
                                        $purchased = false;
                                        try {
                                            $stmt = $pdo->prepare("SELECT * FROM purchases WHERE user_id = :user_id AND course_id = :course_id");
                                            $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
                                            $stmt->bindParam(':course_id', $course['course_id'], PDO::PARAM_INT);
                                            $stmt->execute();
                                            if ($stmt->rowCount() > 0) {
                                                $purchased = true;
                                            }
                                        } catch (PDOException $e) {
                                            echo "Error checking purchase status: " . $e->getMessage();
                                        }
                                        ?>
                                        <?php if ($purchased): ?>
                                            <a href="view_lesson.php?id=<?php echo htmlspecialchars($course['course_id']); ?>" class="btn">View the Lessons</a>
                                        <?php else: ?>
                                            <a href="course_details.php?id=<?php echo htmlspecialchars($course['course_id']); ?>" class="btn">Buy the Course</a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <a href="login.php" class="btn">Buy the Course</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No courses found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

</body>

</html>
