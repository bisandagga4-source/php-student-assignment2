<?php
include 'conuction4.php';
if(isset($_POST ['create_account'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "INSERT INTO users(name,email,password)
              VALUES ('$name','$email','$password')";

    $result = $connection->query($sql);

    if($result == true){
        echo "insertion done";
    }else{
        echo "fail";
    }

}
?>