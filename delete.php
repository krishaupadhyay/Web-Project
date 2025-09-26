<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "charusat_hostel";

$conn = new mysqli($host, $user, $pass, $dbname);

// check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string(trim($_POST['username']));
    $email = $conn->real_escape_string(trim($_POST['email']));
    $password = trim($_POST['password']);

    // find user from db
    $sql = "SELECT * FROM registration WHERE username='$username' AND email='$email'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();

        // check password
        if (password_verify($password, $row['password'])) {

            // delete from both tables
            $delete1 = "DELETE FROM registration WHERE username='$username' AND email='$email'";
            // $delete2 = "DELETE FROM registerdata WHERE username='$username' AND email='$email'";

            if ($conn->query($delete1) ) {
                echo "<script>
                        alert('✅ Account deleted successfully from both tables!');
                        window.location.href = 'register.html';
                      </script>";
            } else {
                echo "<script>
                        alert('❌ Error deleting account: " . $conn->error . "');
                        window.history.back();
                      </script>";
            }

        } else {
            echo "<script>
                    alert('❌ Incorrect password!');
                    window.history.back();
                  </script>";
        }
    } else {
        echo "<script>
                alert('❌ User not found!');
                window.history.back();
              </script>";
    }
}

$conn->close();
?>
