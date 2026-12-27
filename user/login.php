<?php 
session_start();
require_once "usernav.php";
require_once "../Config/Connection/db_connect.php";

$response = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Sanitize input
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);

    // Database check for login
    $user = login($email, $password, $pdo);

    if ($user) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role']; 
        $_SESSION['loggedin'] = true;


        // Redirect based on user role
        if ($user['role'] == 'admin') {
            header('Location: ../admin/userview.php');
        } else if ($user['role'] == 'student') {
            header('Location: index.php');
        }
        exit;
    } else {
        $response['message'] = 'Invalid email or password.';
        echo "<script>alert('{$response['message']}');</script>";
    }
}

function login($email, $password, $pdo) {
    try {
        // Query to fetch user data based on email
        $query = "SELECT * FROM users WHERE email = :email";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Debugging: Display the email being queried
        echo "Querying user with email: " . htmlspecialchars($email) . "<br>";

        if ($user) {
            // Verify password
            if (password_verify($password, $user['password'])) {
                return $user;
            } else {
                // Debugging message for password mismatch
                echo "Password verification failed for user: " . $email . "<br>";
                error_log("Password verification failed for user: " . $email);
            }
        } else {
            // Debugging message for user not found
            echo "User not found: " . $email . "<br>";
            error_log("User not found: " . $email);
        }
    } catch (PDOException $e) {
        // Debugging message for database error
        echo "Database error: " . $e->getMessage() . "<br>";
        error_log("Database error: " . $e->getMessage());
    }
    return false;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - CHIKARA</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="login-container">
    <div class="login-box">
        <h2>Login</h2>
        <?php if (!empty($response['message'])): ?>
            <script>alert('<?php echo htmlspecialchars($response['message']); ?>');</script>
        <?php endif; ?>
        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn">Login</button>
        </form>
        <p>Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</div>
</body>
</html>
