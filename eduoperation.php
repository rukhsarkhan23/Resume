<?php
include("dbcon.php");
session_start();
if(isset($_POST["education"])) // button name 
    {
        $id=$_SESSION["id"];
        $course=$_POST["course"];
        $collagename=$_POST["collage"];
        $passingyear=$_POST["year"];
        
         $sql="INSERT INTO `education`(`id`, `course`, `collage name`, `passing year`) VALUES ('$id','$course','$collagename','$passingyear')";
         $run=mysqli_query($link,$sql);
         if($run)
            {
             echo"<script>alert('data added successfully')</script>";
             echo"<script>open('Education.php','_self')</script>";

            }
           else{
            echo"<script>alert('data not added')</script>";
            echo"<script>open('Education.php','_self')</script>";
           } 
     }
         
         
    if(isset($_POST["update"]))//update
    {

        $id=$_POST["id"];
        $course=$_POST["course"];
        $collagename=$_POST["collage"];
        $passingyear=$_POST["year"];
        $sql="UPDATE `education` SET `course`='$course',`collage name`='$collagename',`passing year`='$passingyear' WHERE id=$id and course='$course' ";
        $run=mysqli_query($link,$sql);
        if($run)
        {
            echo"<script>alert('data addedsuccessfully')</script>";
            echo"<script>open('Education.php','_self')</script>";
        }
        else{
            echo"<script>alert ('data not added')</script>";
             echo"<script>open('Education.php','_self')</script>";

        }
    }

    
     //delete
    if(isset($_GET["delete"]))
        {
            $id=$_GET["delete"];
            $edu=$_GET["edu"];
            $sql="DELETE FROM `education` WHERE id=$id and course='$edu'";
            $run=mysqli_query($link,$sql);
        if($run)
            {
                echo "<script>alert('data deleted')</script>";
                echo "<script>open('Education.php','_self')</script>";
            }
            else
                {
                    echo "<script>alert('data not deleted')</script>";
                    echo "<script>open('Education.php','_self')</script>";

                }
        }


?>
