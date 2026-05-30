<?php
include 'conuction4.php';
$id = $_GET['id'];
$sql = "SELECT * FROM news WHERE id ='$id'";
$result = $connection->query($sql);
$row = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset = 'UTF-8'>
    <meta name = 'viewport' content='width=device-width , initial-scale=1.0'>
    <title> Edit News </title>
</head>
<body> 
    <center>
        <h1>edit news</h1>
        <form action = "edit_news_process.php" method="post">
            <input type = "hidden" name="id" value = "<?php echo $row['id'];?>">
            <br>
            <input type = 'text' name = "title" value= "<?php echo $row['title'];?>">
            <br>
            <textarea name = "details"> <?php echo $row['details'];?></textarea>
            <br>
            <input type = "submit" name = "edit_news" value = "edit news">
            <br>
</form>
    </center>
</body>
</html>