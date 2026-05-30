<?php
include 'conuction4.php';
$id = $_GET['id'];
$sql = "UPDATE news SET deleted = '1' WHERE id='$id'";
$result = $connection->query($sql);
if($result == true){
    echo"news deleted";
}else{
    echo"faill";
}
?>