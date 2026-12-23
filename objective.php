
<!DOCTYPE html>
<html lang="">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Title Page</title>

        <!-- Bootstrap CSS -->
        <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">

        <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
        <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
        <!--[if lt IE 9]>
            <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.3/html5shiv.js"></script>
            <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
        <![endif]-->
    </head>
      <?php
        include("header.php");
        include("dbcon.php");
        $id="";
        $objective="";
        if(isset($_GET["edit"]))
            {
            $id=$_GET["edit"];
            $objective=$_GET["obj"];
            $obj1=$_GET["obj"];
            $sql=mysqli_query($link,"select * from objective where id=$id and objective='$objective' ");
            $row=mysqli_fetch_array($sql);
            $objective=$row["objective"];
            }
        ?>
    <body>
       
       
       <div class="container">
        
       
       
        <?php
        //session_start();
        //echo "<h1>".  $_SESSION['username']."</h1>";
        ?>
        <div class="panel panel-primary">
              <div class="panel-heading">
                    <h3 class="panel-title">Objective</h3>
              </div>
              <div class="panel-body">
                    <form action="objoperation.php" method="POST" class="form-horizontal" role="form">
                                <input type="hidden" name="id" id="input" class="form-control" placeholder="objective" value="<?php echo $id?>">
                                <input type="hidden" name="obj" id="input" class="form-control" placeholder="objective" value="<?php echo $obj1?>">
                            <div class="form-group">
                               
                               <label for="input-id" class="col-sm-2">objective</label>
                               
                               <input type="text" name="objective" id="input" class="form-control" placeholder="objective" value="<?php echo $objective?>">
                               
                            </div>
                            <div class="form-group">
                                <?php
                                if($id=="")
                                    {
                                           ?>
                                            <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                                        
                                        <button type="submit" class="btn btn-primary" name="save">save</button>
                                        
                                    </div>
                                    <?php
                                    }
                                   else{
                                    ?>
                                    
                                        <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                                            
                                            <button type="submit" class="btn btn-success" name="Update">update</button>
                                            
                                        </div>
                                        <?php
                                   }
                                    ?>
                                    </div>
                              </form>
                             
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>objective</th>
                                        <th>option</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                       <?php
                                       include("dbcon.php");
                                       $id=$_SESSION['id'];
                                       $run=mysqli_query($link,"select * from objective where id=$id");
                                       while($row=mysqli_fetch_array($run))
                                        {
                                         ?>
                                         <tr>
                                            <td><?php echo $row["objective"];?></td>
                                            <td>
                                             <a href="objective.php?edit=<?php echo $row['id']?>&obj=<?php echo $row["objective"]?>"><button type="button" class="btn btn-success">Edit</button></a>
                                            <a href="objoperation.php?delete=<?php echo $row['id']?>&obj=<?php echo $row["objective"]?>" onclick="return confirm('are you sure want to delete?')"><button type="button" class="btn btn-danger" name="delete">delete</button></a>
                                             </td>
                                              
                                         </tr>
                                          
                                         <?php

                                         }
                                        ?>
                                      
                                    </tr>
                                </tbody>
                            </table>
                            
                  
                    
              </div>
        </div>
        
       </div>
       
       <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
        
       </div>
       

        <!-- jQuery -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <!-- Bootstrap JavaScript -->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    </body>
</html>
