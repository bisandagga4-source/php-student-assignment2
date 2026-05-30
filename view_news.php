<?php
include 'conuction4.php';
$sql = "SELECT * FROM news WHERE deleted='0'";
$result = $connection->query($sql);
?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <title> View News </title>
</head>
<body>
    <center>
        <h1>View News</h1>
        <table border="1">
        <tr>
            <th>id</th>
            <th>title</th>
            <th>category id</th>
            <th>details</th>
            <th>delete</th>
            <th>edit</th>
            <th>image</th>
        </tr>
<?php while($row = $result->fetch_assoc()){?>
    <tr>
        <td><?php echo $row['id'];?></td>
        <td><?php echo $row['title'];?></td>
        <td><?php echo $row['category_id'];?></td>
        <td><?php echo $row['details'];?></td>
        <td><a href = "delete_news.php?id=<?php echo $row['id'];?>"> Delete </a> </td>
        <td><a  href = "edit_news.php?id=<?php echo $row['id'];?>"> Edit </a> </td>
        <td><img src = "images/<?php echo $row['image']; ?>"width ="100"></td>
    </tr>
<?php } ?>
</table>
    </center>
</body>
</html>