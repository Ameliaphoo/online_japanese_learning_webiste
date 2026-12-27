<?php
require_once "../Config/Connection/db_connect.php";

if (isset($_GET['id'])) {
    $user_id = $_GET['id'];
    
    // Fetch user data based on user_id
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = :user_id");
    $stmt->execute(['user_id' => $user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        die("User not found.");
    }
} else {
    die("Invalid request.");
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    // Update user in the database
    $stmt = $pdo->prepare("UPDATE users SET username = :username, email = :email, password = :password, role = :role WHERE user_id = :user_id");
    $stmt->execute([
        'username' => $username,
        'email' => $email,
        'password' => password_hash($password, PASSWORD_DEFAULT), // Hash the password
        'role' => $role,
        'user_id' => $user_id
    ]);

    header("Location: userview.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link href="https://cdn.lineicons.com/4.0/lineicons.css" rel="stylesheet" />
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <div class="form-box">
            <a href="userview.php" class="back-link"><i class="lni lni-arrow-left"></i>Back</a>
            <h2>Edit User</h2>
            <form action="" method="POST">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                
                <label for="password">Password</label>
                <input type="password" id="password" name="password">
                
                <label for="role">Role</label>
                <select id="role" name="role" required>
                    <option value="admin" <?php if ($user['role'] === 'admin') echo 'selected'; ?>>admin</option>
                    <option value="student" <?php if ($user['role'] === 'student') echo 'selected'; ?>>student</option>
                </select>
                
                <button type="submit">Update User</button>
            </form>
        </div>
    </div>

</body>
</html>
