<?php

$conn = mysqli_connect("localhost","root","", "jio");

if(!$conn){
    die("could not connect". mysqli_connect_error());}
$   
    $id=$_POST['id'];
    $name=$_POST['name'];
    $email=$_POST['email'];
    $number=$_POST['number'];

    $q="INSERT INTO data(id, name, email, number) VALUES ('$id', '$name', '$email', '$number')";
mysqli_query($conn,$q);

header("location: index.php");
    mysqli_close($conn);
?>