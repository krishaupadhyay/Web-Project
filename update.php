<?php
$host="localhost";
$user="root";
$pass="";
$dbname="charusat_hostel";
$conn = new mysqli($host,$user,$pass,$dbname);
if($conn->connect_error){
    die("Database connection failed: ".$conn->connect_error);
}

// Handle form submission
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $old_username = $conn->real_escape_string($_POST['old_username']);
    $old_email    = $conn->real_escape_string($_POST['old_email']);
    $username     = $conn->real_escape_string($_POST['username']);
    $email        = $conn->real_escape_string($_POST['email']);
    $password     = trim($_POST['password']);

    // If password field is not empty, hash it
    $password_sql = "";
    if(!empty($password)){
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $password_sql = ", password='$hashed'";
    }

    $sql = "UPDATE registration SET Username='$username', Email='$email' $password_sql
            WHERE Username='$old_username' AND Email='$old_email'";

    if($conn->query($sql) === TRUE){
        echo "<script>alert('✅ User updated successfully'); window.location.href='registerData.php';</script>";
    } else {
        echo "<script>alert('❌ Update failed: ".$conn->error."'); window.history.back();</script>";
    }
    exit();
}

// Fetch user data for form
$username = isset($_GET['username']) ? $_GET['username'] : '';
$email    = isset($_GET['email']) ? $_GET['email'] : '';

$sql = "SELECT * FROM registration WHERE username='$username' AND email='$email'";
$result = $conn->query($sql);
if($result->num_rows !== 1){
    echo "<script>alert('❌ User not found'); window.location.href='display_users.php';</script>";
    exit();
}
$user = $result->fetch_assoc();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update User</title>
 <style>
    body {
      /* background-image: url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1950&q=80'); */
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      background-color: #f0f4f8;
      color: #1e293b;
      font-family: 'Poppins', sans-serif;
      margin: 0;
      padding: 0;
      line-height: 1.6;
      justify-content: space-between;
      display: flex;
      flex-direction: column;
      min-height: 100vh;

      /* padding-top: 120px; */
    }

    /* ======================================================header section css========================================================== */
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
      margin: 0;
      border-radius: 10%;
      ;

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


    /* ======================================================================================================== */

    main {
      flex: 1;
    }

    .links {
      display: flex;
      gap: 10px;
    }

    .links a {
      color: white;
      text-decoration: none;
      padding: 10px 16px;
      background-color: #4a6cf7;
      border-radius: 30%;
      transition: background-color 0.3s ease;
    }

    .links a:hover {
      background-color: #3853c8;
      text-decoration: underline;
    }



    .login-box {
      background: #fff;

      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
      width: 100%;
      max-width: 360px;
      margin: 20px auto;


      justify-content: center;

    }
.up{

    background-color: #6c63ff;
    color: #fff;
     border-radius: 6px;
  
}
    .login-container {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 80vh;
    }

    .login-logo {
      display: block;
      margin: 0 auto 20px auto;
      width: 200px;
      height: auto;
    }

    .form-group {
      margin-bottom: 10px;
    }

    .form-group label {
      display: inline-block;
      margin-bottom: 6px;
      color: #555;
    }

    .form-group input {
      width: 100%;
      padding:10px;
      border: 1px solid #ccc;
      border-radius: 6px;
    
    }

    input:focus {
      border-color: #6c63ff;
      outline: none;
    }


    button {
      width: 100%;
      padding: 10px;
      background-color: #6c63ff;
      color: #fff;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      font-size: 16px;
    }

    button:hover {
      background-color: #6c63ff;
    }

    .register-link a {
      background-color: white;
      color: blue;


      font-display: auto;
      font-size: medium;
      font: 1em sans-serif;


    }

    /* =============================================footer====================================== */
    .footer {
      background-color: #2f3fc8;
      color: white;
      text-align: center;
      padding: 0;
      margin-top: 10px;
      margin-bottom: 0;
    }

    .footer:a {
      color: white;
    }
  </style>
</head>
<body> <header>
    <!-- <h2>Charusat Hostel</h2> -->
    <img
      src="https://d2lk14jtvqry1q.cloudfront.net/media/large_Charotar_University_of_Science_and_Technology_CHARUSAT_Anand_fdce544903_1202e15c5f.png"
      class="logo-img" alt="charusat logo">
    <div class="nav-links">
      <a href="index.html">Home</a>
      <a href="rules.html">Rules</a>
      <a href="fees.html">Fees</a>
      <a href="aboutus.html">About Us</a>
      <a href="login.html">Login</a>
    </div>
  </header>
    <div class="login-box">
          <img
      src="https://d2lk14jtvqry1q.cloudfront.net/media/large_Charotar_University_of_Science_and_Technology_CHARUSAT_Anand_fdce544903_1202e15c5f.png"
      alt="logo" class="login-logo">
      <div class="up"><center><h2>Update User Info</h2></center></div>


<form action="update.php" method="POST">
 <div class="form-group">
    <input type="hidden" name="old_username" value="<?php echo $user['Username']; ?>">
    </div>
     <div class="form-group">
    <input type="hidden" name="old_email" value="<?php echo $user['Email']; ?>">
</div>
 <div class="form-group">
    <label>Username:</label><br>
    <input type="text" name="username" value="<?php echo $user['Username']; ?>" required><br><br>
</div>
 <div class="form-group">
    <label>Email:</label><br>
    <input type="email" name="email" value="<?php echo $user['Email']; ?>" required><br><br>
</div>
 <div class="form-group">
    <label>New Password (leave blank to keep old):</label><br>
    <input type="password" name="password"><br><br>
</div>
    <button type="submit">Update</button>
</form>
</div>
</body>
</html>
