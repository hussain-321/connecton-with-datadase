<?php
include "connection.php";
// if($connection){
//     echo 'connection successful';
// }



// echo 'form handling';

if(isset($_POST['Register'])){
$name = $_POST['uname'];
$email = $_POST['uemail'];
$pass = $_POST['upassword'];
$city = $_POST['city'];
$gender = $_POST['gender'];
// $address = $_POST[''];

// echo $name . '<br> . $email . '<br>' . $pass . '<br>' . $address ;'

$insert = mysqli_query($connection, "Insert into student(Name, Email, Password, city, gender) values('$name', '$email', '$pass', '$city', '$gender')");

if($insert){
    echo "<script>
    alert('data inserted sucessfully')
    window.location.href='register.php';
    </script>";
    
    

} 

}
?>