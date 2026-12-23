<?php
include("dbcon.php");
session_start();
if(isset($_POST["save"]))
{
    $id=$_SESSION['id'];
    $skills=$_POST["skills"];
    $sql="INSERT INTO `skills`(`id`, `skills`) VALUES ('$id','$skills')";
    $run=mysqli_query($link,$sql);
    if($run)
        {
            echo"<script>alert('data addedsuccessfully')</script>";
            echo"<script>open('skills.php','_self')</script>";
        }
    else{
      
       echo"<script>alert('data not added')</script>";
      echo"<script>open('skills.php','_self')</script>";

    }   
    
}

 if(isset($_POST["Update"]))//update
    {

        $id=$_POST["id"];
        $skills=$_POST["skills"];
        $skills1=$_POST["skills1"];
        $sql="UPDATE `skills` SET `skills`='$skills' WHERE id=$id and skills='$skills1'";
        $run=mysqli_query($link,$sql);
        if($run)
        {
            echo"<script>alert('product update successfully')</script>";
            echo"<script>open('skills.php','_self')</script>";
        }
        else{
            echo"<script>alert ('data not added')</script>";
             echo"<script>open('skills.php','_self')</script>";

        }
       
    }
     //delete
    if(isset($_GET["delete"]))
        {
            $id=$_GET["delete"];
            $skl=$_GET["skl"];
            $sql="DELETE FROM `skills` WHERE id=$id and  skills='$skl'";
            $run=mysqli_query($link,$sql);
        if($run)
            {
                echo "<script>alert('data deleted')</script>";
                echo "<script>open('skills.php','_self')</script>";
            }
            else
                {
                    echo "<script>alert('data not deleted')</script>";
                    echo "<script>open('skills.php','_self')</script>";

                }
        }
    ?>    