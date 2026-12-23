<?php
include("dbcon.php");
session_start();
if(isset($_POST["login"]))
{
        $username=$_POST["name"];
        $password=$_POST["pass"];
        $sql="SELECT * FROM `registration` WHERE Name='$username' and Password=$password";
        $run=mysqli_query($link,$sql);
        if(mysqli_num_rows($run)>0)
        {
         $m=mysqli_fetch_array($run);
        $_SESSION['username']=$m[2];//from id num in database
        $_SESSION['id']=$m[0];
        echo "<script>('login successfully')</script>";
        echo"<script>open('objective.php','_self')</script>";
        }
        else{
            echo"<script>('invalid user')</script>";
            echo"<script>open('login.php','_self')</script>";
        }
}



?>