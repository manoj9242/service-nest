<?php
session_start();

// Database configuration
$servername = "localhost";
$username = "root"; // Replace with your database username
$password = ""; // Replace with your database password
$dbname = "worker_database"; // Replace with your database name

// Create a connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (mysqli_error($conn)) {
    die("Connection failed: " . mysqli_error($conn));
}

// Retrieve form data
$uname = $_POST['username'];
$pword = $_POST['password'];

// Prepare SQL query to check if the username and password match in the database
$sql = "SELECT * FROM workers WHERE username = '$uname' AND password = '$pword'"; // Use proper escaping or prepared statements for security in production
$result = mysqli_query($conn, $sql);
$rows = mysqli_num_rows($result);

// Check if login is successful
if ($rows > 0) {
    // Successful login
    echo '<script>
            alert("Login Successful");
            window.location.href = "home.html"; // Redirect to home page
          </script>';
} else {
    // Failed login
    echo '<script>
            alert("Login Failed! Please try again.");
            window.location.href = "workerlogin.html"; // Redirect back to login page
          </script>';
}

// Close the database connection
mysqli_close($conn);
?>