<?php
session_start();


// Check if user is logged in
if (!isset($_SESSION['isLoggedIn']) || $_SESSION['isLoggedIn'] !== true) {
    // Redirect to login page if not logged in
    header("Location: login.html");
    exit();
}

if (empty($_SESSION)) {
    echo "No session is active.";
} else {
    echo "Session is active.";
}
// Get user data from session
$username = $_SESSION['username'];
$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profile - Charusat Hostel</title>
  <style>
    body {
      background-color: #f0f4f8;
      color: #1e293b;
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      line-height: 1.6;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: #2f3fc8;
      color: white;
      padding: 20px 40px;
      position: sticky;
      top: 0;
      z-index: 1000;
      height: 50px;
      padding-left: 10px;
    }

    header h2 {
      margin: 0;
      font-size: 24px;
      color: white;
      text-decoration: underline;
    }

    .logo-img {
      height: 100%;
      max-height: 100%;
      width: auto;
      border-radius: 10%;
    }

    .nav-links a {
      color: white;
      text-decoration: none;
      font-weight: bold;
      padding: 8px 16px;
      border-radius: 20px;
      transition: background-color 0.3s;
    }

    .nav-links a:hover {
      background-color: #ffffff;
      color: #2f3fc8;
    }

    main {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px 20px;
    }

    .profile-box {
      background: #fff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 400px;
      text-align: center;
    }

    .profile-box h2 {
      margin-bottom: 25px;
      color: #3853c8;
    }

    .profile-info {
      text-align: left;
      margin-bottom: 20px;
    }

    .profile-info p {
      margin: 10px 0;
      font-size: 16px;
    }

    .logout-btn {
      display: inline-block;
      padding: 10px 20px;
      background-color: #6c63ff;
      color: white;
      text-decoration: none;
      border-radius: 6px;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }

    .logout-btn:hover {
      background-color: #4a4ccc;
    }

    footer {
      background-color: #2f3fc8;
      color: white;
      text-align: center;
      padding: 15px;
    }
  </style>
</head>

<body>
  <header>
    <img src="https://d2lk14jtvqry1q.cloudfront.net/media/large_Charotar_University_of_Science_and_Technology_CHARUSAT_Anand_fdce544903_1202e15c5f.png"
      class="logo-img" alt="charusat logo">
    <div class="nav-links">
      <a href="index.html">Home</a>
      <a href="rules.html">Rules</a>
      <a href="fees.html">Fees</a>
      <a href="aboutus.html">About Us</a>
         <a href="login.html" class="auth-link">Login</a>
    </div>
  </header>

  <main>
    <div class="profile-box">
      <h2>Welcome, <?php echo htmlspecialchars($username); ?>!</h2>
      <div class="profile-info">
        <p><strong>Username:</strong> <?php echo htmlspecialchars($username);  ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
      </div>
      <a href="index.html" class="logout-btn">Home</a>
    </div>
  </main>

  <footer>
    <p>Changa, Gujarat-388421 ,India</p>
    <p>Email: <a style="color:white" href="mailto:hostel@charusat.edu.in">hostel@charusat.edu.in</a></p>
    <p>Phone: +91 2697 265011</p>
    <p>© 2025 CHARUSAT Girls Hostel. All rights reserved.</p>
  </footer>
  
<script>
  document.addEventListener("DOMContentLoaded", () => {

    const headerAuthLink = document.querySelector(".auth-link");//Header Login/logout link

    function updateHeaderAuth() {
      if (!headerAuthLink) return;

      if (sessionStorage.getItem("isLoggedIn") === "true") {
        //Logged in->show Logout
        headerAuthLink.textContent = "Logout";
        headerAuthLink.href = "#";
        headerAuthLink.onclick = (e) => {
          e.preventDefault();
          sessionStorage.removeItem("isLoggedIn");
          window.location.reload();//reload page to update header
          window.location.href = "index.html";
        };

      } else {
        //loggedout ->show Login

        headerAuthLink.textContent = "Login";
        headerAuthLink.href = "login.html";
        headerAuthLink.onclick = null; // reset click behavior
        // 


      }

    }

    // Run on page load
    updateHeaderAuth();


  });</script>
</body>

</html>
