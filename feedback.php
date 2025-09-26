<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname = "charusat_hostel";

    // Database connection
    $conn = new mysqli($host, $user, $pass, $dbname);

    if ($conn->connect_error) {
        die("Database connection failed: " . $conn->connect_error);
    }

    // Collect form data
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $feedback = trim($_POST['feedback']);
    $rating = intval($_POST['rating']);

    // SQL query (direct insertion)
    $sql = "INSERT INTO feedback (name, email, feedback, rating) 
            VALUES ('$name', '$email', '$feedback', $rating)";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('✅ Thank you for your feedback!'); window.location.href='index.html';</script>";
    } else {
        echo "<script>alert('❌ Error: " . $conn->error . "');</script>";
    }

    $conn->close();
}
?>
