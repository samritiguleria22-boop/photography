<?php
include('connection.php');

if (isset($_POST['submit'])) {
   
    $username = mysqli_real_escape_string($conn, $_POST['user']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    $sql = "SELECT * FROM user WHERE username='$username'";
    $result = mysqli_query($conn, $sql);
    $count_user = mysqli_num_rows($result);

   
    $sql = "SELECT * FROM user WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    $count_email = mysqli_num_rows($result);

    if ($count_user == 0 && $count_email == 0) {
       
        $sql = "INSERT INTO signup1 (username, email, address, phone) 
                VALUES ('$username', '$email', '$address', '$phone')";
        
        $result = mysqli_query($conn, $sql);

        if ($result) {
            echo '<script>
                    alert("Registration successful!");
                    window.location.href = "index.php";
                  </script>';
        } else {
            echo '<script>
                    alert("Error during registration");
                    window.location.href = "registration.php";
                  </script>';
        }
    } else {
        if ($count_user > 0) {
            echo '<script>
                    alert("Username already exists!!");
                    window.location.href = "registration.php";
                  </script>';
        }
        if ($count_email > 0) {
            echo '<script>
                    alert("Email already exists!!");
                    window.location.href = "registration.php";
                  </script>';
        }
    }
}
?>