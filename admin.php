<?php
include '../config.php';

$result = mysqli_query($conn,"SELECT * FROM requests ORDER BY date DESC");
?>

<!DOCTYPE html>
<html lang="uk">

<head>
<meta charset="UTF-8">
<title>Адмін панель | АкваБуд</title>

<style>

body{
font-family: Arial;
background:#f4f4f4;
padding:40px;
}

h1{
text-align:center;
}

table{
width:100%;
border-collapse:collapse;
background:white;
}

th,td{
padding:12px;
border:1px solid #ccc;
text-align:left;
}

th{
background:#0077b6;
color:white;
}

</style>

</head>

<body>

<h1>Заявки клієнтів</h1>

<table>

<tr>
<th>ID</th>
<th>Ім'я</th>
<th>Телефон</th>
<th>Тип басейну</th>
<th>Повідомлення</th>
<th>Дата</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['phone']; ?></td>
<td><?php echo $row['type']; ?></td>
<td><?php echo $row['message']; ?></td>
<td><?php echo $row['date']; ?></td>
</tr>

<?php } ?>

</table>

</body>

</html>