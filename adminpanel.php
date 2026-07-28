<?php
// Connection for photography_db
$host = "localhost";
$user = "root";
$pass = "";
$photodb = "photography_db";

$conn = new mysqli($host, $user, $pass, $photodb);
if ($conn->connect_error) {
    die("Connection to photography_db failed: " . $conn->connect_error);
}

// Booking tables
$tables = ['bookings', 'bookings2', 'booking3', 'bookings4'];

// Accept/Reject action
if (isset($_GET['action'], $_GET['booking_id'], $_GET['table'])) {
    $action = $_GET['action'];
    $booking_id = (int)$_GET['booking_id'];
    $table = $_GET['table'];

    if (in_array($table, $tables) && in_array($action, ['accept', 'reject'])) {
        $status = ($action === 'accept') ? 'Accepted' : 'Rejected';
        $stmt = $conn->prepare("UPDATE `$table` SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $booking_id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: adminpanel.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Booking Panel</title>
    <style>
        body {
            background-color: #111;
            color: #f0f0f0;
            font-family: Arial, sans-serif;
            padding: 20px;
            position: relative;
        }

        h1, h2 {
            color: #edc305;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 40px;
        }

        th, td {
            padding: 10px;
            border: 1px solid #444;
            text-align: center;
        }

        th {
            background-color: #222;
        }

        a {
            padding: 5px 10px;
            background-color: #333;
            color: white;
            text-decoration: none;
            margin: 0 4px;
            border-radius: 5px;
        }

        a:hover {
            background-color: #edc305;
            color: black;
        }

        .section {
            margin-top: 60px;
        }

        /* Logout button styles */
        .logout-button {
            background-color: #e74c3c;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        .logout-button:hover {
            background-color: #c0392b;
        }

        /* Position logout button at top right */
        .logout-container {
            position: absolute;
            top: 20px;
            right: 20px;
        }
    </style>
</head>
<body>

<!-- Logout Button on the Top Right -->
<div class="logout-container">
    <form action="logout.php" method="post">
        <button type="submit" class="logout-button">Logout</button>
    </form>
</div>

<h1>Admin Booking Panel</h1>

<?php foreach ($tables as $table): ?>
    <div class="section">
        <h2><?= ucfirst($table) ?> </h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Booking Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php
            $result = $conn->query("SELECT * FROM `$table` ORDER BY created_at DESC");
            if ($result && $result->num_rows > 0):
                while ($row = $result->fetch_assoc()):
            ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['created_at'] ?></td>
                <td><?= $row['status'] ?></td>
                <td>
                    <a href="?action=accept&booking_id=<?= $row['id'] ?>&table=<?= $table ?>">Accept</a>
                    <a href="?action=reject&booking_id=<?= $row['id'] ?>&table=<?= $table ?>">Reject</a>
                </td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="5">No bookings found.</td></tr>
            <?php endif; ?>
        </table>
    </div>
<?php endforeach; ?>

<!-- ✅ Registered Users Table from db2 -->
<?php
// Connect to db2 for user list
$db2_conn = new mysqli($host, $user, $pass, "db2");
if ($db2_conn->connect_error) {
    die("Connection to db2 failed: " . $db2_conn->connect_error);
}
$user_result = $db2_conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<div class="section">
    <h2>Registered Users</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>User Name</th>
            <th>Email</th>
        </tr>
        <?php if ($user_result && $user_result->num_rows > 0): ?>
            <?php while ($user = $user_result->fetch_assoc()): ?>
                <tr>
                    <td><?= $user['id'] ?></td>
                    <td><?= htmlspecialchars($user['name']) ?></td>
                    <td><?= htmlspecialchars($user['email']) ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="3">No registered users found.</td></tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
