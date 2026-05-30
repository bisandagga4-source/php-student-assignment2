<?php
session_start();
include 'conuction4.php';
if(isset($_POST ['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$password'";
    $result = $connection->query($sql);

    if($result->num_rows > 0){
         $data = $result->fetch_assoc();
         $_SESSION['authUser'] = $data;
         header("Location:dashboard.php");
         
    }else{
          echo'wrong email or password';
} 
}
?>
