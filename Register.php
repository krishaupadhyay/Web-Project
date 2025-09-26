<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database credentials
    $host = "localhost";
    $user = "root";   // XAMPP default user
    $pass = "";       // XAMPP default has no password
    $dbname = "charusat_hostel"; // your DB name

    // Create connection
    $conn = new mysqli($host, $user, $pass, $dbname);

    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }

    // Get form values
    $username = $conn->real_escape_string(trim($_POST['username']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm-password']);

    // Check password match
    if ($password !== $confirm_password) {
        echo "<script>alert('❌ Passwords do not match!'); window.history.back();</script>";
        exit;
    }

    // // Encrypt password (important!)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // SQL query to insert new user
    $sql = "INSERT INTO registration (username, email, password) 
            VALUES ('$username', '$email', '$hashed_password')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('✅ Registration successful! You can now login.'); window.location.href='login.html';</script>";
    } else {
        echo "<script>alert('❌ Error: " . $conn->error . "'); window.history.back();</script>";
    }


    //sava Data in text file also 
     // --- SAVE TO TEXT FILE ALSO ---
    $file = "registrations.txt";  // file will be created in the same folder
    $entry = "Username: $username | Email: $email | Password: $hashed_password" . PHP_EOL;

    // Append new line of data
    if (file_put_contents($file, $entry, FILE_APPEND | LOCK_EX)) {
        echo "<script>alert('✅ Registration successful! Data saved in DB and text file.'); window.location.href='login.html';</script>";
    } else {
        echo "<script>alert('⚠️ Registered in DB, but failed to save in text file.'); window.location.href='login.html';</script>";
    }
    $conn->close();
}
?>
