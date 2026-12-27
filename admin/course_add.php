<?php
require_once "../Config/Connection/db_connect.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $course_name = $_POST['course_name'];
    $level = $_POST['level'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    $photo = $_FILES['course_photo']['name'];
    $target_dir = "../Config/assets/images/";
    $target_file = $target_dir . basename($photo);

    // Attempt to upload the file
    if (move_uploaded_file($_FILES['course_photo']['tmp_name'], $target_file)) {
        // Prepare the SQL statement
        $stmt = $pdo->prepare("INSERT INTO courses (course_name, level, price, description, course_photo) VALUES (:course_name, :level, :price, :description, :course_photo)");

        // Bind parameters
        $stmt->bindParam(':course_name', $course_name);
        $stmt->bindParam(':level', $level);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':course_photo', $photo); // Save only the photo name

        // Execute the statement
        if ($stmt->execute()) {
            header("Location: courseview.php?message=Course successfully added");
            exit();
        } else {
            echo "Error adding course.";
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
    <title>Add Course</title>
    <link href="https://cdn.lineicons.com/4.0/lineicons.css" rel="stylesheet" />
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="content">
        <a href="courseview.php" class="back-link"><i class="lni lni-chevron-left"></i> Back to Courses</a>
        <div class="form-container">
            <div class="form-box">
                <form action="course_add.php" method="POST" enctype="multipart/form-data">
                    <h2>Add New Course</h2>
                    <label for="course_name">Course Name</label>
                    <input type="text" id="course_name" name="course_name" required>
                    
                    <label for="level">Level</label>
                    <input type="text" id="level" name="level" required>
                    
                    <label for="price">Price</label>
                    <input type="number" id="price" name="price" required>
                    
                    <label for="description">Description</label>
                    <textarea id="description" name="description" required></textarea>
                    
                    <label for="course_photo">Course Photo</label>
                    <input type="file" id="course_photo" name="course_photo" accept="image/*" onchange="previewImage(event)">
                    
                    <div class="preview-container">
                        <img id="photoPreview" src="" alt="Image Preview" style="display:none; width:200px; height:auto; margin-top:10px;">
                    </div>
                    
                    <button type="submit">Add Course</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function(){
                const output = document.getElementById('photoPreview');
                output.src = reader.result;
                output.style.display = 'block';
            };
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</body>

</html>
