

<?php 
// if($_SERVER["REQUEST_METHOD"]=="POST")
// {
//     //DATABSE CREDENTIAL
//     $host='localhost';
//     $user='root';
//     $pass='';
//     $dbname ='login';

//     $conn = new mysqli($host,$user,$pass,$dbname);
//     if($conn->connect_error){
//         die("connnection failed");
//     }else{
//         echo "connection sucessfull!";
//     }



//     $userame=$conn->real_escape_string(trim($_POST['username']));
//     $email =$conn->real_escape_string(trim($_POST['email']));
//     $pass=$conn->trim($_POST['password']);
//     $confirm=$conn->trim($_POST['confirmpass']);

//     if(!($pass==$confirm)){
//       echo "password dont match" ;
//       exit ; 
//     }

//     $passhash=password_hash($pass,PASSWORD_DEFAULT);

//     $sql = "INSERT INTO users(username,password ,email)
//     VALUES ('$username','$passhash','$email')";

 
// }

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $conn= new mysqli('loaclhost','root','','dbname');
     
    $username=$conn->real_escape_string(trim($_POST['username']));
    $email=$conn->real_escape_string(trim($_POST['email']));
    $password=trim($_POST['password']);

    $sql="SELECT * FROM users WHERE username=='$username' AND email=='$email'";
    $result=$conn->query(sql);

if($result && $result->num_rows>0){
    $user=$result->fetch_assoc();
    echo 
}





}


?>