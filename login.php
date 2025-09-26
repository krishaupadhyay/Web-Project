<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Check POST data
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email    = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if (!$username || !$email || !$password) {
        echo "<script>alert('❌ Please fill all fields'); window.history.back();</script>";
        exit();
    }

    // Database connection
    $conn = new mysqli("localhost", "root", "", "charusat_hostel");
    if ($conn->connect_error) {
        die("❌ Database connection failed: " . $conn->connect_error);
    }

    // Escape user input for SQL query
    $username = $conn->real_escape_string($username);
    $email    = $conn->real_escape_string($email);

    // SQL query (without prepared statement)
    $sql = "SELECT * FROM registration WHERE Username='$username' AND Email='$email'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Check password (hashed in DB)
        if (password_verify($password, $user['password'])) {
            $_SESSION['isLoggedIn'] = true;
            $_SESSION['username']   = $user['Username'];
            $_SESSION['email']      = $user['Email'];
               setcookie("username", $user['Username'], time() + 60, "/");
                  setcookie("email", $user['Email'], time() + 60, "/");


             echo "<script>
                    sessionStorage.setItem('isLoggedIn', 'true');
                    sessionStorage.setItem('username', '" . addslashes($user['Username']) . "');
                    sessionStorage.setItem('email', '" . addslashes($user['Email']) . "');
                    alert('✅ Login successful!\\nUsername: ' + getCookie('username') + '\\nEmail: ' + getCookie('email'));

                    window.location.href='index.html';

                    function getCookie(name) {
                        let matches = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
                        return matches ? decodeURIComponent(matches[1]) : '';
                    }
                   </script>";
            // header("Location: index.html");
            // exit();
        } else {
            echo "<script>alert('❌ Incorrect password!'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('❌ No account found'); window.location.href='Register.html';</script>";
    }

    $conn->close();
}
?>
