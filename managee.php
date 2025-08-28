<?php

include('config.php');
if(isset($_POST['btn'])){

$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];
$role=$_POST['role'];

$query=" INSERT INTO `users`(`name`, `email`, `password`, role) 

VALUES ('$name','$email','$password','$role')";
$run=mysqli_query($con,$query);

if($run){

    echo "<script> alert('data inserted' );</script>";

}

else{

echo "<script> alert('data not inserted' );</script>";
}


}


?>


