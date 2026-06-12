<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "coffee_challenge"
);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

?>