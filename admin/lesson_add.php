<?php
require_once "../Config/Connection/db_connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $course_name = $_POST['course_name'];
    $lesson_title = $_POST['lesson_title'];
    $lesson_content = $_POST['lesson_content'];
    $video_file = $_FILES['video_file']['name'];
    $target_dir = "../Config/assets/videos/";
    $target_file = $target_dir . basename($video_file);

    // Attempt to upload the video file
    if (move_uploaded_file($_FILES['video_file']['tmp_name'], $target_file)) {
        // Find course_id by course_name
        $stmt = $pdo->prepare("SELECT course_id FROM courses WHERE course_name = :course_name");
        $stmt->execute([':course_name' => $course_name]);
        $course = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($course) {
            $course_id = $course['course_id'];

            // Prepare the SQL statement
            $stmt = $pdo->prepare("INSERT INTO lessons (course_id, lesson_title, lesson_content, video_file) VALUES (:course_id, :lesson_title, :lesson_content, :video_file)");

            // Bind parameters
            $stmt->bindParam(':course_id', $course_id);
            $stmt->bindParam(':lesson_title', $lesson_title);
            $stmt->bindParam(':lesson_content', $lesson_content);
            $stmt->bindParam(':video_file', $video_file); // Save only the video file name

            // Execute the statement
            if ($stmt->execute()) {
                header("Location: lesson.php?message=Lesson successfully added");
                exit();
            } else {
                echo "Error adding lesson.";
            }
        } else {
            echo "Invalid course selected.";
        }
    } else {
        echo "Sorry, there was an error uploading your file.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Lesson</title>
    <link href="https://cdn.lineicons.com/4.0/lineicons.css" rel="stylesheet" />
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="content">
        <a href="lesson.php" class="back-link"><i class="lni lni-chevron-left"></i> Back to Lessons</a>
        <div class="form-container">
            <div class="form-box">
                <form action="lesson_add.php" method="POST" enctype="multipart/form-data">
                    <h2>Add New Lesson</h2>
                    <label for="course_name">Course Name</label>
                    <select id="course_name" name="course_name" required>
                        <option value="">Select a Course</option>
                        <?php
                        // Fetch courses from the database
                        $query = "SELECT course_name FROM courses";
                        $stmt = $pdo->query($query);
                        $courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($courses as $course) {
                            echo "<option value=\"" . htmlspecialchars($course['course_name']) . "\">" . htmlspecialchars($course['course_name']) . "</option>";
                        }
                        ?>
                    </select>
                    
                    <label for="lesson_title">Lesson Title</label>
                    <input type="text" id="lesson_title" name="lesson_title" required>
                    
                    <label for="lesson_content">Lesson Content</label>
                    <textarea id="lesson_content" name="lesson_content" required></textarea>
                    
                    <label for="video_file">Video File</label>
                    <input type="file" id="video_file" name="video_file" accept="video/*" onchange="previewVideo(event)" required>
                    
                    <div class="preview-container">
                        <video id="videoPreview" controls style="display:none; width:300px; height:auto; margin-top:10px;">
                            <source id="videoSource" src="" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    
                    <button type="submit">Add Lesson</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewVideo(event) {
            const reader = new FileReader();
            reader.onload = function(){
                const video = document.getElementById('videoPreview');
                const source = document.getElementById('videoSource');
                source.src = reader.result;
                video.style.display = 'block';
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</body>
</html>
