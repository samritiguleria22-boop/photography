<?php
session_start();
include 'db_connect.php';  

// Define session variables for the booking date and table
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $selectedDate = $_POST['date'];

    // Store the selected date and table name in the session
    $_SESSION['booking_date'] = $selectedDate;
    $_SESSION['booking_table'] = 'bookings4'; // Set table name for commercial bookings

    // Check if the selected day is even (no availability)
    $selectedDay = (int)date('d', strtotime($selectedDate));
    if ($selectedDay % 2 === 0) {
        $error_message = "No availability for this day.";
    } else {
        // Insert the booking into the bookings4 table
        $sql = "INSERT INTO bookings4 (date, status) VALUES (?, 'pending')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $selectedDate);

        if ($stmt->execute()) {
            $success_message = "Booking submitted successfully! Awaiting admin approval.";
        } else {
            $error_message = "Error submitting booking. Please try again.";
        }
        $stmt->close();
    } 
    // Proceed with inserting the booking into the database
    $created_at = date("Y-m-d H:i:s"); // Get the current timestamp
    $sql = "INSERT INTO bookings4 (date, status, created_at) VALUES (?, 'pending', ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $selectedDate, $created_at);

    if ($stmt->execute()) {
        // ✅ Store the booking timestamp in the session for later use (in dashboard)
        $_SESSION['user_created_at'] = $created_at;

        $success_message = "Booking submitted successfully! Awaiting admin approval.";
        $show_contact_info = true;
    } else {
        $error_message = "Error submitting booking. Please try again.";
    }
    $stmt->close();
    
}

$show_contact_info = false; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portrait Booking</title>
    <style>
       body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #2f2f2f, #111);
            color: #fff;
            margin: 0;
            padding: 0;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            max-width: 500px;
            width: 100%;
            margin: 50px 20px;
            padding: 30px;
            background: #222;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
            text-align: center;
            transition: transform 0.3s ease-in-out;
        }

        .container:hover {
            transform: scale(1.05);
        }

        h2 {
            font-size: 28px;
            color: #f39c12;
            letter-spacing: 2px;
        }

        .calendar {
            margin-top: 20px;
        }

        input[type="date"] {
            padding: 12px;
            font-size: 18px;
            border-radius: 5px;
            border: none;
            width: 100%;
            background-color: #444;
            color: white;
            margin-bottom: 20px;
            transition: background-color 0.3s ease;
        }

        input[type="date"]:focus {
            background-color: #555;
            outline: none;
        }

        button {
            background-color: #f39c12;
            color: white;
            border: none;
            padding: 12px 20px;
            cursor: pointer;
            border-radius: 5px;
            font-size: 18px;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #e67e22;
        }

        button:active {
            background-color: #d35400;
        }

        .error {
            margin-top: 15px;
            color: red;
            font-size: 18px;
        }

        .success {
            margin-top: 15px;
            color: green;
            font-size: 18px;
        }

        .contact-box {
            margin-top: 20px;
            background-color: #333;
            padding: 15px;
            border-radius: 8px;
            font-size: 16px;
            color: #fff;
        }

        .home-button {
            margin-top: 40px;
            background-color: #f39c12;
            padding: 16px 30px;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            font-size: 20px;
            display: inline-block;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .home-button:hover {
            background-color: #e67e22;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
            transform: translateY(-2px);
        }

        .home-button:active {
            background-color: #d35400;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            transform: translateY(2px);
        }

    </style>
</head>
<body>

    <div class="container">
        <h2>commercial Booking</h2>
        <p>Check out our availability and book the date and time that works for you</p>
        
        <div class="calendar">
            <form method="POST" action="book4.php">
                <label for="date">Select a Date:</label>
                <input type="date" id="date" name="date" required>
                <button type="submit">Check Availability & Book</button>
            </form>
        </div>

        <?php if (isset($error_message)): ?>
            <p class="error"><?php echo $error_message; ?></p>
        <?php endif; ?>
        <?php if (isset($success_message)): ?>
            <p class="success"><?php echo $success_message; ?></p>
        <?php endif; ?>

        <?php if ($show_contact_info): ?>
        <div class="contact-box">
            📞 This is the contact from where you can get information about your booking approval:<br><br>
            <strong>Support Team:</strong> +1 (555) 123-4567<br>
            <strong>Email:</strong> support@commercialbookings.com
        </div>
        <?php endif; ?>

        <a href="Home.php" class="home-button">Back to Home</a> 

    </div>

</body>
</html>

<?php $conn->close(); ?> 
