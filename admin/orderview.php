<?php
require_once "nav.php";
require_once "../Config/Connection/db_connect.php";

$filter_date = '';
$purchases = [];

try {
    if (isset($_GET['filter_date']) && !empty($_GET['filter_date'])) {
        $filter_date = $_GET['filter_date'];
        $query = "SELECT p.purchase_id, c.course_name, u.username, c.price, p.payment_method, DATE_FORMAT(p.purchase_date, '%Y-%m-%d %H:%i:%s') AS purchase_date 
                  FROM purchases p 
                  JOIN courses c ON p.course_id = c.course_id 
                  JOIN users u ON p.user_id = u.user_id 
                  WHERE DATE(p.purchase_date) = :filter_date";
        $stmt = $pdo->prepare($query);
        $stmt->execute(['filter_date' => $filter_date]);
    } else {
        $query = "SELECT p.purchase_id, c.course_name, u.username, c.price, p.payment_method, DATE_FORMAT(p.purchase_date, '%Y-%m-%d %H:%i:%s') AS purchase_date 
                  FROM purchases p 
                  JOIN courses c ON p.course_id = c.course_id 
                  JOIN users u ON p.user_id = u.user_id";
        $stmt = $pdo->query($query);
    }
    $purchases = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase View</title>
    <link href="https://cdn.lineicons.com/4.0/lineicons.css" rel="stylesheet" />
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="content">
        <div class="action-container">
            <div class="filter-container">
                <form action="" method="GET">
                    <input type="date" name="filter_date" value="<?php echo htmlspecialchars($filter_date); ?>" placeholder="Filter by date">
                    <button type="submit"><i class="lni lni-search"></i></button>
                </form>
            </div>
            <div class="view-all-container">
                <button class="view-all-btn" onclick="window.location.href='orderview.php';">View All</button>
            </div>
        </div>

        <div style="overflow-x:auto;">
            <table id="posts">
                <thead>
                    <tr>
                        <th style="width:5%">ID</th>
                        <th style="width:20%">Course Name</th>
                        <th style="width:20%">Username</th>
                        <th style="width:10%">Price</th>
                        <th style="width:20%">Payment Method</th>
                        <th style="width:25%">Order Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($purchases)): ?>
                        <?php foreach ($purchases as $purchase): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($purchase['purchase_id']); ?></td>
                                <td><?php echo htmlspecialchars($purchase['course_name']); ?></td>
                                <td><?php echo htmlspecialchars($purchase['username']); ?></td>
                                <td><?php echo htmlspecialchars($purchase['price']); ?></td>
                                <td><?php echo htmlspecialchars($purchase['payment_method']); ?></td>
                                <td><?php echo htmlspecialchars($purchase['purchase_date']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">No purchases found for the selected date.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>
