<?php
require_once "../Config/Connection/db_connect.php";

if (isset($_GET['id'])) {
    $course_id = $_GET['id'];
    
    // Fetch course data based on course_id
    $stmt = $pdo->prepare("SELECT * FROM courses WHERE course_id = :course_id");
    $stmt->execute(['course_id' => $course_id]);
    $course = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$course) {
        die("Course not found.");
    }
} else {
    die("Invalid request.");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $course_name = $_POST['course_name'];
    $level = $_POST['level'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    // Handle file upload
    $upload_dir = '../Config/assets/images/';
    $upload_file = $upload_dir . basename($_FILES['course_photo']['name']);
    $file_type = strtolower(pathinfo($upload_file, PATHINFO_EXTENSION));

    if (isset($_FILES['course_photo']) && $_FILES['course_photo']['error'] == UPLOAD_ERR_OK) {
        // Validate file type (e.g., only allow images)
        if (in_array($file_type, ['jpg', 'jpeg', 'png', 'gif'])) {
            if (move_uploaded_file($_FILES['course_photo']['tmp_name'], $upload_file)) {
                // Update course in the database
                $stmt = $pdo->prepare("UPDATE courses SET course_name = :course_name, level = :level, price = :price, description = :description, course_photo = :course_photo WHERE course_id = :course_id");
                $stmt->execute([
                    'course_name' => $course_name,
                    'level' => $level,
                    'price' => $price,
                    'description' => $description,
                    'course_photo' => basename($_FILES['course_photo']['name']),
                    'course_id' => $course_id
                ]);

                header("Location: courseview.php"); // Redirect to the course list page
                exit();
            } else {
                $error = "Failed to upload file.";
            }
        } else {
            $error = "Invalid file type. Only JPG, JPEG, PNG, and GIF files are allowed.";
        }
    } else {
        // No file was uploaded, continue with the update without changing the photo
        $stmt = $pdo->prepare("UPDATE courses SET course_name = :course_name, level = :level, price = :price, description = :description WHERE course_id = :course_id");
        $stmt->execute([
            'course_name' => $course_name,
            'level' => $level,
            'price' => $price,
            'description' => $description,
            'course_id' => $course_id
        ]);

        header("Location: courseview.php"); // Redirect to the course list page
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
    <link href="https://cdn.lineicons.com/4.0/lineicons.css" rel="stylesheet" />
    <link rel="stylesheet" href="style.css">
    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('photoPreview');
            
            if (file) {
                const reader = new FileReader();
                
                reader.onload = function() {
                    preview.src = reader.result;
                }
                
                reader.readAsDataURL(file);
            } else {
                preview.src = '';
            }
        }
    </script>
</head>
<body>
    <div class="form-container">
        <div class="form-box">
            <a href="courseview.php" class="back-link"><i class="lni lni-arrow-left"></i>Back</a>
            <h2>Edit Course</h2>
            <form action="" method="POST" enctype="multipart/form-data">
                <label for="course_name">Course Name</label>
                <input type="text" id="course_name" name="course_name" value="<?php echo htmlspecialchars($course['course_name']); ?>" required>
                
                <label for="level">Level</label>
                <input type="text" id="level" name="level" value="<?php echo htmlspecialchars($course['level']); ?>" required>
                
                <label for="price">Price</label>
                <input type="text" id="price" name="price" value="<?php echo htmlspecialchars($course['price']); ?>" required>
                
                <label for="description">Description</label>
                <textarea id="description" name="description" required><?php echo htmlspecialchars($course['description']); ?></textarea>
                
                <label for="course_photo">Course Photo</label>
                <input type="file" id="course_photo" name="course_photo" accept="image/*" onchange="previewImage(event)">
                <img id="photoPreview" src="../Config/assets/images/<?php echo htmlspecialchars($course['course_photo']); ?>" alt="Course Photo Preview" style="max-width: 200px; display: block; margin-top: 10px;">
                
                <button type="submit">Update Course</button>
            </form>
        </div>
    </div>
</body>
</html>
