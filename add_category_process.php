<?php
include 'conuction4.php';
if(isset($_POST ['add_category'])){
    $name = $_POST['name'];
    $sql = "INSERT INTO categories(name) VALUES('$name')";
    $result = $connection->query($sql);

    if($result == true){
        echo "category added";
    }else{
        echo "fail";
    }

    }

?>