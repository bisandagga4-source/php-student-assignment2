<?php
include 'conuction4.php';
$sql = "SELECT * FROM categories";
$result = $connection -> query($sql);

?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset = 'UTF-8'>
    <meta name = 'viewport' content='width=device-width , initial-scale=1.0'>
    <title> dashboard </title>
</head>
<body>
    <center>
        <h1>Add News</h1>
        <form action = "add_news_process.php" method="post" enctype = "multipart/form-data">
            <input type = "text" name = "title" placeholder = "news title">
            <br><br>
            <select name = "category_id">
        <?php while($row = $result -> fetch_assoc()){?>
            <option value="<?php echo $row['id'];?>">
                <?php echo $row['name'];?>
            </option>
            <?php } ?>
        </select>
        <br><br>
        <textarea name = "details" placeholder = "news details">
        </textarea>
        <br><br>
        <input type ="file" name ="image">
        <br><br>
        <input type = "submit" value = "add news" name = "add_news">
        </form>
        
    </center>
</body>
</html>