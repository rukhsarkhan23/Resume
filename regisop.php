<?php
include("dbcon.php");
if (isset($_POST["Register"]))
{
    
    $name=$_POST["name"];
    $user=$_POST["username"];
    $email=$_POST["email"];
    $pass=$_POST["password"];
    $sql="INSERT INTO`registration`( `Name`, `Username`,`Email`, `Password`)VALUES('$name',' $user',' $email','  $pass')";
    $run=mysqli_query($link,$sql);
   if($run)
            {
            echo "<script>open(data inserted successfully)</script>";
            echo "<script>open('login.php','_self')</script>";
            }

    else   
             {
             echo"<script>alert(data not inserted)</script>";  
            echo "<script>alert('Registration.php,'_self')</script>"; 
            }        
}
    
?>
