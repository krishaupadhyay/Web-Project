<?php
session_start();
// Check if user is logged in
if (!isset($_SESSION['isLoggedIn']) || $_SESSION['isLoggedIn'] !== true) {
    // Redirect to login page if not logged in
    header("Location: login.html");
    exit();
}
$host="localhost";
$user="root";
$pass="";
$dbname="charusat_hostel";

$conn=new mysqli($host,$user,$pass,$dbname);
if($conn->connect_error){

   die("Database connection failed:".$conn->connect_error);

}
//============================code for delete handle======================

//==============================Fatch Data form DB=================
$sql="SELECT username,email  FROM registration";
$result=$conn->query($sql);

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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

        /* ================================main========================== */
        main {
            flex: 1;
        }

        /* ==================================table========================== */

        .table-container {
            overflow-x: auto;
            margin-top: 20px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #f7faff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        .data-table th,
        .data-table td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
            font-size: 16px;
        }

        .data-table thead {
            background-color: #2f3fc8;
            color: white;
        }


        /* ==================================footer======================== */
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

<body>
    <header>

        <img src="https://d2lk14jtvqry1q.cloudfront.net/media/large_Charotar_University_of_Science_and_Technology_CHARUSAT_Anand_fdce544903_1202e15c5f.png"
            class="logo-img" alt="charusat logo">
        <div class="nav-links">
            <a href="index.html">Home</a>
            <a href="rules.html">Rules</a>
            <a href="fees.html">Fees</a>
            <a href="abouatus.html">About Us</a>
            <a href="login.html" class="auth-link">Login</a>
        </div>
    </header>



    <section>
        <div class="table-container">
            <table class="data-table">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Delete/Update</th>
                    </tr>
                </thead>
                <tbody>
               <?php
               if($result->num_rows>0){
                  $no=1;
                  while($row=$result->fetch_assoc()){
                  echo"<tr>
                  <td>".$no++."</td>
                  <td>".$row['username']."</td>
                  <td>".$row['email']."</td>
              <td>
                <a href='delete.html'>Delete</a> /
                <a href='update.php?username=".$row['username']."&email=".$row['email']."'>Update</a>
              </td>
                  </tr>";
                  
               }
            }
            else{
echo"<tr><td colspan='4'>No users Found</td></tr>";

                  }




               
               ?>



                </tbody>
            </table>
        </div>
    </section>




    <footer class="footer">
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