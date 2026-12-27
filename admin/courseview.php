<?php
require_once "nav.php";
require_once "../Config/Connection/db_connect.php";

$query = "SELECT * FROM courses";
$stmt = $pdo->query($query);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
            <button class="add-user-btn" onclick="window.location.href='course_add.php';">
                <i class="lni lni-plus"></i>Add Course
            </button>
        </div>
        <div style="overflow-x:auto;">
            <table id="posts">
                <thead>
                    <tr>
                        <th style="width:5%">ID</th>
                        <th style="width:10%">Name</th>
                        <th style="width:15%">Photo</th>
                        <th style="width:10%">Level</th>
                        <th style="width:10%">Price</th>
                        <th style="width:40%">Description</th>
                        <th style="width:10%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($courses as $course) : ?>
                        <tr>
                            <td><?php echo htmlspecialchars($course['course_id']); ?></td>
                            <td><?php echo htmlspecialchars($course['course_name']); ?></td>
                            <td>
                                <img src="../Config/assets/images/<?php echo htmlspecialchars($course['course_photo']); ?>" alt="Course Photo" style="width:100px; height:auto;">
                            </td>

                            <td><?php echo htmlspecialchars($course['level']); ?></td>
                            <td><?php echo htmlspecialchars($course['price']); ?></td>
                            <td><?php echo htmlspecialchars($course['description']); ?></td>
                            <td>
                                <a href="course_edit.php?id=<?php echo htmlspecialchars($course['course_id']); ?>"><i class="lni lni-pencil-alt"></i></a>
                                <a href="#" class="delete-btn" data-id="<?php echo htmlspecialchars($course['course_id']); ?>"><i class="lni lni-trash-can"></i></a>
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
                <p>Are you sure you want to delete this course?</p>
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