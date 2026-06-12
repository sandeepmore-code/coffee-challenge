<?php

include 'db.php';

$type = $_POST['meeting_type'];
$date = $_POST['meeting_date'];
$time = $_POST['meeting_time'];

$sql = "
INSERT INTO meeting_requests
(
meeting_type,
meeting_date,
meeting_time
)
VALUES
(
'$type',
'$date',
'$time'
)
";

if(mysqli_query($conn,$sql)){
    echo "success";
}else{
    echo "error";
}
?>
