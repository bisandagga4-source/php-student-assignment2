<?php
include 'conuction4.php';
if(isset($_POST ['edit_news'])){
    $id = $_POST['id'];
    $title = $_POST['title'];
    $details = $_POST['details'];
    $sql = "UPDATE news SET title = '$title',details = '$details' WHERE id = '$id'";
    $result = $connection->query($sql);
    if($result == true){
        echo "news updated";
    }else{
        echo "fail";
    }

}
?>