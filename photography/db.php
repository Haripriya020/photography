<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "photography_db"
);

if(!$conn){
    die("Connection Failed");
}

?>