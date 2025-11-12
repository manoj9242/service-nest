<?php
// Database configuration
$servername = "localhost";
$username = "root"; // Replace with your database username
$password = ""; // Replace with your database password
$dbname = "users_db"; // Ensure this matches your actual database name

// Create a connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("CONNECTION FAILED! " . mysqli_connect_error());
}

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $name = $_POST['name'];
    $username = $_POST['username'];
    $pword = $_POST['password'];
    $confirm_password = $_POST['confirm-password'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];

    // Check if passwords match
    if ($pword !== $confirm_password) {
        echo '<script>alert("Passwords do not match."); window.location.href="usersignup.html";</script>';
    } else {
        // Insert data into the database without hashing
        $sql = "INSERT INTO users (name, username, password, contact, email) 
                VALUES ('$name', '$username', '$pword', '$contact', '$email')";

        // Execute the query
        if (mysqli_query($conn, $sql)) {
            echo '<script>alert("Signup successful!"); window.location.href="userlogin.html";</script>';
        } else {
            echo '<script>alert("Error: ' . mysqli_error($conn) . '"); window.location.href="usersignup.html";</script>';
        }
    }
}

// Close the connection
mysqli_close($conn);
?>
