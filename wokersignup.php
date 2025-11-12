<?php
// Database configuration
$servername = "localhost";
$username = "root"; // Replace with your database username
$password = ""; // Replace with your database password
$dbname = "worker_db"; // Ensure this matches your actual database name

// Create a connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("CONNECTION FAILED! " . mysqli_connect_error());
}

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $aadhar_number = $_POST['aadhar-number'];
    $name = $_POST['name'];
    $username = $_POST['username'];
    $pword = $_POST['password'];
    $confirm_password = $_POST['confirm-password'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $age = $_POST['age'];
    $experience = $_POST['experience'];
    $work_type = $_POST['work-type'];

    // Check if passwords match
    if ($pword !== $confirm_password) {
        echo '<script>alert("Passwords do not match."); window.location.href="workersignup.html";</script>';
    } else {
        // Insert data into the database without hashing the password
        $sql = "INSERT INTO workers (aadhar_number, name, username, password, contact, email, age, experience, work_type) 
                VALUES ('$aadhar_number', '$name', '$username', '$pword', '$contact', '$email', '$age', '$experience', '$work_type')";

        // Execute the query
        if (mysqli_query($conn, $sql)) {
            echo '<script>alert("Signup successful!"); window.location.href="workerlogin.html";</script>';
        } else {
            echo '<script>alert("Registration Failed! TRY Again"); window.location.href="workersignup.html";</script>';
        }
    }
}

// Close the connection
mysqli_close($conn);
?>
