<?php

include 'db.php';

$result =
mysqli_query(
$conn,
"SELECT * FROM meeting_requests
ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Responses</title>

</head>

<body>

<h2>
Meeting Responses
</h2>

<table border="1"
cellpadding="10">

<tr>

<th>Option</th>

<th>Date</th>

<th>Time</th>

<th>Submitted</th>

</tr>

<?php

while(
$row =
mysqli_fetch_assoc($result)
){

?>

<tr>

<td>
<?php
echo $row['meeting_type'];
?>
</td>

<td>
<?php
echo $row['meeting_date'];
?>
</td>

<td>
<?php
echo $row['meeting_time'];
?>
</td>

<td>
<?php
echo $row['created_at'];
?>
</td>

</tr>

<?php
}
?>

</table>

</body>

</html>