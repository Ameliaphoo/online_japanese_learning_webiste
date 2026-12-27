<?php
require_once "nav.php";
require_once "../Config/Connection/db_connect.php";

$search = '';
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $query = "SELECT * FROM users WHERE username LIKE :search";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['search' => '%' . $search . '%']);
} else {
    $query = "SELECT * FROM users";
    $stmt = $pdo->query($query);
}
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
        <div class="action-container">
            <div class="add-user-container">
                <button class="add-user-btn" onclick="window.location.href='user_add.php';">
                    <i class="lni lni-plus"></i>Add User
                </button>
            </div>
            <div class="search-container">
                <form action="" method="GET">
                    <input type="text" name="search" placeholder="Search by username">
                    <button type="submit"><i class="lni lni-search"></i></button>
                </form>
            </div>
            <div class="view-all-container">
                <button class="view-all-btn" onclick="window.location.href='userview.php';">View All</button>
            </div>
        </div>

        <div style="overflow-x:auto;">
            <table id="posts">
                <thead>
                    <tr>
                        <th style="width:5%">ID</th>
                        <th style="width:30%">Name</th>
                        <th style="width:30%">Email</th>
                        <th style="width:10%">Role</th>
                        <th style="width:5%">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['user_id']); ?></td>
                            <td><?php echo htmlspecialchars($user['username']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['role']); ?></td>
                            <td>
                                <a href="user_edit.php?id=<?php echo htmlspecialchars($user['user_id']); ?>"><i class="lni lni-pencil-alt"></i></a>
                                <a href="#" class="delete-btn" data-id="<?php echo htmlspecialchars($user['user_id']); ?>"><i class="lni lni-trash-can"></i></a>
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
                <p>Are you sure you want to delete this user?</p>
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
            window.location.href = `user_delete.php?id=${deleteUrl}`;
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
