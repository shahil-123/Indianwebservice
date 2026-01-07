<?php

session_start();

include('../config.php');

if(isset($_POST['submit']))
{

    $name = $_POST['user'];
    $pass = $_POST['password'];

    $sql = "SELECT name,password FROM `admin` WHERE name='$name' AND password='$pass'";
    $query = mysqli_query($con,$sql);
    $number = mysqli_num_rows($query);
    $bag = mysqli_fetch_assoc($query);

    if($number == 1)
    {
        $_SESSION['name']=$bag;
        $_SESSION["status"]= true;

        header("Location:index.php");
    }else{

    
        header("Location: login.php");
    
    }



}else{

    
    header("Location: login.php");

}





?>

