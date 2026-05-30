<?php
include 'conuction4.php';
$sql = "SELECT * FROM news WHERE deleted ='1'";
$result = $connection->query($sql);
?>

<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset = 'UTF-8'>
    <meta name = 'viewport' content='width=device-width , initial-scale=1.0'>
    <title> Deleted News </title>

</head>
<body> 
    <center>
    <h1> Deleted News </h1>
    <table border='1'>
    <tr>
        <th>id</th>
        <th>title</th>
        <th>category id </th>
        <th>details</th>
    </tr>
    <?php while ($row = $result-> fetch_assoc()){?>
        <tr>
            <td><?php echo $row['id'];?></td>
            <td><?php echo $row['title'];?></td>
            <td><?php echo $row['category_id'];?></td>
            <td><?php echo $row['details'];?></td>

        </tr>
   <?php } ?>
</table>
</body>
</html>