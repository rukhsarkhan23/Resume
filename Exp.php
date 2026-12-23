<?php
include("dbcon.php");
session_start();
if(isset($_POST["save"]))
{
   
    $id=$_SESSION['id'];
    $job=$_POST["job"];
    $companyname=$_POST["company"];
    $start=$_POST["start"];
    $end=$_POST["end"];
    $sql="INSERT INTO `experience`(`id`, `JobTitle`, `CompanyName`, `StartDate`,`enddate`) VALUES ('$id','$job','$companyname','$start','$end')";
    $run=mysqli_query($link,$sql);
    if($run)
        {
            echo"<script>alert('data addedsuccessfully')</script>";
            echo"<script>open('experience.php','_self')</script>";
        }
    else{
       // die(mysqli_error($link));
       echo"<script>alert('data not added')</script>";
      echo"<script>open('experience.php','_self')</script>";

    }   
    
}
 if(isset($_POST["Update"]))//update
    {

        $id=$_POST["id"];
         $job=$_POST["job"];
         $companyname=$_POST["company"];
         $start=$_POST["start"];
         $end=$_POST["end"];
         $job1=$_POST["job1"];
        $sql="UPDATE `experience` SET `JobTitle`='$job',`CompanyName`='$companyname',`StartDate`='$start',`enddate`='$end' WHERE id=$id and JobTitle='$job1'";
        $run=mysqli_query($link,$sql);
        if($run)
        {
            echo"<script>alert('product update successfully')</script>";
            echo"<script>open('experience.php','_self')</script>";
        }
        else{
            echo"<script>alert ('data not added')</script>";
             echo"<script>open('experience.php','_self')</script>";

        }
    }
    //delete
    if(isset($_GET["delete"]))
        {
            $id=$_GET["delete"];
            $exp=$_GET["exp"];
            $sql="DELETE FROM `experience` WHERE id=id and JobTitle='$exp'";
            $run=mysqli_query($link,$sql);
        if($run)
            {
                echo "<script>alert('data deleted')</script>";
                echo "<script>open('Experience.php','_self')</script>";
            }
            else
                {
                    echo "<script>alert('data not deleted')</script>";
                    echo "<script>open('Experience.php','_self')</script>";

                }
        }

?>
