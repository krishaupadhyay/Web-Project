<?php
session_start();

// Read cookies before deleting them
$username = isset($_COOKIE['username']) ? $_COOKIE['username'] : '';
$email    = isset($_COOKIE['email']) ? $_COOKIE['email'] : '';

// Destroy PHP session
session_unset();
session_destroy();

// Delete cookies by setting past expiration
setcookie("username", "", time() - 3600, "/");
setcookie("email", "", time() - 3600, "/");

// Remove JS sessionStorage and alert cookie info
echo "<script>
        alert('✅ Logging out!\\nUsername: ' + '$username' + '\\nEmail: ' + '$email');
        sessionStorage.removeItem('isLoggedIn');
        sessionStorage.removeItem('username');
        sessionStorage.removeItem('email');

        // Redirect to index page
        window.location.href='index.html';
      </script>";
exit;
?>