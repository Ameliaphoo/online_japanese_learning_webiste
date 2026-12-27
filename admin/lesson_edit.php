<?php
require_once "../Config/Connection/db_connect.php";
session_start();

if (isset($_GET['id'])) {
    $lesson_id = $_GET['id'];
    
    // Fetch lesson data based on lesson_id
    $stmt = $pdo->prepare("SELECT * FROM lessons WHERE lesson_id = :lesson_id");
    $stmt->execute(['lesson_id' => $lesson_id]);
    $lesson = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$lesson) {
        die("Lesson not found.");
    }

    // Fetch all courses for the dropdown
    $course_stmt = $pdo->query("SELECT course_id, course_name FROM courses");
    $courses = $course_stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    die("Invalid request.");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lesson_title = $_POST['lesson_title'];
    $lesson_content = $_POST['lesson_content'];
    $course_id = $_POST['course_id'];

    // Handle file upload
    $upload_dir = '../Config/assets/videos/';
    $upload_file = $upload_dir . basename($_FILES['video_file']['name']);
    $file_type = strtolower(pathinfo($upload_file, PATHINFO_EXTENSION));

    if (isset($_FILES['video_file']) && $_FILES['video_file']['error'] == UPLOAD_ERR_OK) {
        // Validate file type (e.g., only allow video files)
        if (in_array($file_type, ['mp4', 'avi', 'mov'])) {
            if (move_uploaded_file($_FILES['video_file']['tmp_name'], $upload_file)) {
                // Update lesson in the database with video file
                $stmt = $pdo->prepare("UPDATE lessons SET lesson_title = :lesson_title, lesson_content = :lesson_content, course_id = :course_id, video_file = :video_file WHERE lesson_id = :lesson_id");
                $stmt->execute([
                    'lesson_title' => $lesson_title,
                    'lesson_content' => $lesson_content,
                    'course_id' => $course_id,
                    'video_file' => basename($_FILES['video_file']['name']),
                    'lesson_id' => $lesson_id
                ]);

                header("Location: lesson.php"); // Redirect to the lesson list page
                exit();
            } else {
                $error = "Failed to upload file.";
            }
        } else {
            $error = "Invalid file type. Only MP4, AVI, and MOV files are allowed.";
        }
    } else {
        // No file was uploaded, continue with the update without changing the video
        $stmt = $pdo->prepare("UPDATE lessons SET lesson_title = :lesson_title, lesson_content = :lesson_content, course_id = :course_id WHERE lesson_id = :lesson_id");
        $stmt->execute([
            'lesson_title' => $lesson_title,
            'lesson_content' => $lesson_content,
            'course_id' => $course_id,
            'lesson_id' => $lesson_id
        ]);

        header("Location: lesson.php"); // Redirect to the lesson list page
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Lesson</title>
    <link href="https://cdn.lineicons.com/4.0/lineicons.css" rel="stylesheet" />
    <link rel="stylesheet" href="style.css">
    <script>
        function previewVideo(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('videoPreview');
            const source = document.getElementById('videoSource');
            
            if (file) {
                const reader = new FileReader();
                
                reader.onload = function() {
                    source.src = reader.result;
                    preview.style.display = 'block';
                }
                
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        }
    </script>
</head>
<body>
    <div class="form-container">
        <div class="form-box">
            <a href="lesson.php" class="back-link"><i class="lni lni-arrow-left"></i>Back</a>
            <h2>Edit Lesson</h2>
            <?php if (isset($error)) echo '<p style="color:red;">' . $error . '</p>'; ?>
            <form action="" method="POST" enctype="multipart/form-data">
                <label for="lesson_title">Lesson Title</label>
                <input type="text" id="lesson_title" name="lesson_title" value="<?php echo htmlspecialchars($lesson['lesson_title']); ?>" required>
                
                <label for="lesson_content">Lesson Content</label>
                <textarea id="lesson_content" name="lesson_content" required><?php echo htmlspecialchars($lesson['lesson_content']); ?></textarea>
                
                <label for="course_id">Course Name</label>
                <select id="course_id" name="course_id" required>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?php echo $course['course_id']; ?>" <?php echo $course['course_id'] == $lesson['course_id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($course['course_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="video_file">Video File</label>
                <input type="file" id="video_file" name="video_file" accept="video/*" onchange="previewVideo(event)">
                <video id="videoPreview" controls style="display:none; width:300px; height:auto; margin-top:10px;">
                    <source id="videoSource" src="../Config/assets/videos/<?php echo htmlspecialchars($lesson['video_file']); ?>" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                
                <button type="submit">Update Lesson</button>
            </form>
        </div>
    </div>
</body>
</html>
