<?php
include("dbcon.php");
session_start();
if(isset($_POST["save"]))
{
    $objective=$_POST["objective"];
    $id=$_SESSION['id'];
    $sql="INSERT INTO `objective`(`id`,`objective`) VALUES ('$id','$objective')";
    $run=mysqli_query($link,$sql);
    if($run)
        {
            echo"<script>alert('data addedsuccessfully')</script>";
            echo"<script>open('objective.php','_self')</script>";
        }
    else{
        echo"<script>alert('object not added')</script>";
        echo"<script>open('objective.php','_self')</script>";

    }   
    
}


    if(isset($_POST["Update"]))//update
    {

        $id=$_POST["id"];
        $obective=$_POST["objective"];
        $objold=$_POST["obj"];
        $sql="UPDATE `objective` SET `objective`='$obective' WHERE id=$id and objective='$objold'";
        $run=mysqli_query($link,$sql);
        if($run)
        {
            echo"<script>alert('product update successfully')</script>";
            echo"<script>open('objective.php','_self')</script>";
        }
        else{
            echo"<script>alert ('data not added')</script>";
             echo"<script>open('objective.php','_self')</script>";

        }
    }
    

     //delete
    if(isset($_GET["delete"]))
        {
            $id=$_GET["delete"];
            $obj=$_GET["obj"];
            $sql="delete from objective where id=$id and objective='$obj'";
            $run=mysqli_query($link,$sql);
        if($run)
            {
                echo "<script>alert('object  deleted')</script>";
                echo "<script>open('objective.php','_self')</script>";
            }
            else
                {
                    echo "<script>alert('data not deleted')</script>";
                    echo "<script>open('objective.php','_self')</script>";

                }
        }
?>

