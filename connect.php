<?php
if($_SERVER['REQUEST_METHOD']=='POST'){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $gender=$_POST['gender'];
    $mobile=$_POST['mobile'];
    $password=$_POST['password'];


$con=new mysqli('localhost','root','Za81as@#1212','form');
if($con){
    // echo "Connection successful";
    $sql="insert into `data`(name,email,gender,mobile,password)value('$name','$email','$gender','$mobile','$password')";
    $result=mysqli_query($con,$sql);
    if($result){
        echo "Data inserted successfully";
    }else{
        die(mysqli_error($con));
    }

}else{
    die(mysqli_error($con));
}

}
?>