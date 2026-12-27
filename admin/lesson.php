<?php
require_once "nav.php";
require_once "../Config/Connection/db_connect.php";

$query = "SELECT * FROM lessons";
$stmt = $pdo->query($query);
$lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CHIKARA</title>
    <link href="https://cdn.lineicons.com/4.0/lineicons.css" rel="stylesheet" />
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="content">
        <div class="add-user-container">
            <button class="add-user-btn" onclick="window.location.href='lesson_add.php';">
                <i class="lni lni-plus"></i>Add Lesson
            </button>
        </div>
        <div style="overflow-x:auto;">
            <table id="posts">
                <thead>
                    <tr>
                        <th style="width:5%">ID</th>
                        <th style="width:15%">Name</th>
                        <th style="width:20%">Video</th>
                        <th style="width:50%">Content</th>
                        <th style="width:10%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lessons as $lesson) : ?>
                        <tr>
                            <td><?php echo htmlspecialchars($lesson['lesson_id']); ?></td>
                            <td><?php echo htmlspecialchars($lesson['lesson_title']); ?></td>
                            <td>
                                <video width="150" controls>
                                    <source src="../uploads/<?php echo htmlspecialchars($lesson['video_file']); ?>" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            </td>
                            <td><?php echo nl2br(htmlspecialchars($lesson['lesson_content'])); ?></td>
                            <td>
                                <a href="lesson_edit.php?id=<?php echo htmlspecialchars($lesson['lesson_id']); ?>"><i class="lni lni-pencil-alt"></i></a>
                                <a href="#" class="delete-btn" data-id="<?php echo htmlspecialchars($lesson['lesson_id']); ?>"><i class="lni lni-trash-can"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal -->
    <div id="confirmationModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">Delete Confirmation</div>
            <div class="modal-body">
                <p>Are you sure you want to delete this lesson?</p>
            </div>
            <div class="modal-footer">
                <button id="cancelBtn" class="cancel-btn">No</button>
                <button id="confirmBtn" class="confirm-btn">Yes</button>
            </div>
        </div>
    </div>

    <script>
        // Modal elements
        const modal = document.getElementById("confirmationModal");
        const cancelBtn = document.getElementById("cancelBtn");
        const confirmBtn = document.getElementById("confirmBtn");
        let deleteUrl = "";

        // Show the modal
        document.querySelectorAll(".delete-btn").forEach(btn => {
            btn.addEventListener("click", function(event) {
                event.preventDefault();
                deleteUrl = this.getAttribute("data-id");
                modal.style.display = "block";
            });
        });

        // Cancel button click
        cancelBtn.onclick = function() {
            modal.style.display = "none";
        }

        // Confirm button click
        confirmBtn.onclick = function() {
            window.location.href = `course_delete.php?id=${deleteUrl}`;
        }

        // Close the modal if user clicks outside of it
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>
</body>

</html>