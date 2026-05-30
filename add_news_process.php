<?php
include 'conuction4.php';
if(isset($_POST ['add_news'])){
    $title = $_POST['title'];
    $category_id = $_POST['category_id'];
    $details = $_POST['details'];
    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp_name, "images/".$image);
    $sql = "INSERT INTO news(title, category_id, details, image)

    VALUES('$title','$category_id','$details','$image')";
    $result = $connection -> query($sql);
if($result == true){
echo"news added";
}else{
    echo"fail";
}
}
?>