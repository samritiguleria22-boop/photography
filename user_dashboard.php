<?php
session_start();
include 'db_connect.php';

// Check if session variable exists
if (!isset($_SESSION['user_created_at'])) {
    echo "<p style='text-align:center;color:red;'>No bookings found. Please book a session first.</p>";
    exit;
}

// Then display them as needed

$created_at = $_SESSION['user_created_at'];
$booking_tables = ['bookings', 'bookings2', 'booking3', 'bookings4'];
$user_bookings = [];

foreach ($booking_tables as $table) {
    $sql = "SELECT id, date, status, created_at FROM $table WHERE created_at = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $created_at);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $row['table_name'] = $table;
        $user_bookings[] = $row;
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Bookings</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f7f7f7;
            margin: 0;
            padding: 0;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #f39c12;
            color: white;
            padding: 15px 30px;
        }

        .header h2 {
            margin: 0;
        }

        .header div {
            display: flex;
            align-items: center;
        }

        .book-service-btn {
            background-color: #27ae60;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 16px;
            margin-right: 15px;
        }

        .book-service-btn:hover {
            background-color: #1e8449;
        }

        .logout-btn {
            background-color: #e74c3c;
            border: none;
            color: white;
            padding: 10px 18px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        .logout-btn:hover {
            background-color: #c0392b;
        }

        .container {
            padding: 30px;
            max-width: 1000px;
            margin: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f39c12;
            color: white;
            text-transform: uppercase;
        }

        tr:hover {
            background-color: #f2f2f2;
        }

        .status-accepted {
            color: green;
            font-weight: bold;
        }

        .status-rejected {
            color: red;
            font-weight: bold;
        }

        .status-pending {
            color: gray;
            font-weight: bold;
        }

        .no-bookings {
            text-align: center;
            font-size: 18px;
            margin-top: 40px;
            color: #666;
        }
    </style>
</head>
<body>

<div class="header">
    <h2>Your Bookings</h2>
    <div>
        <a href="Services.php" class="book-service-btn">Book a Service</a>
        <button class="logout-btn" onclick="window.location.href='userlogout.php'">Logout</button>
    </div>
</div>

<div class="container">
<?php if (count($user_bookings) === 0): ?>
    <p class="no-bookings">No bookings found.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Booking ID</th>
                <th>Service Table</th>
                <th>Booking Date</th>
                <th>Created At</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($user_bookings as $booking): ?>
                <tr>
                    <td><?php echo htmlspecialchars($booking['id']); ?></td>
                    <td><?php echo htmlspecialchars($booking['table_name']); ?></td>
                    <td><?php echo htmlspecialchars($booking['date']); ?></td>
                    <td><?php echo htmlspecialchars($booking['created_at']); ?></td>
                    <td>
                        <?php
                            $status = strtolower($booking['status']);
                            if ($status === 'accepted') {
                                echo "<span class='status-accepted'>Accepted</span>";
                            } elseif ($status === 'rejected') {
                                echo "<span class='status-rejected'>Rejected</span>";
                            } else {
                                echo "<span class='status-pending'>Pending</span>";
                            }
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
</div>

</body>
</html>