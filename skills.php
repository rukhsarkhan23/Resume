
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
        $skills="";
        
        if(isset($_GET["edit"]))
            {
            $id=$_GET["edit"];
            $skills=$_GET["skills"];
            $skills1=$_GET["skills"];
            $sql=mysqli_query($link,"SELECT * FROM `skills` WHERE id=$id and skills='$skills'");
            $row=mysqli_fetch_array($sql);
        //  $job=$row["Job Title"];
            $skills=$row["skills"]; 
            }
            
        ?>
    <body>
       
            <?php
           
            ?>
            <div class="container">
                
                <div class="panel panel-primary">
                      <div class="panel-heading">
                            <h3 class="panel-title">Skills</h3>
                      </div>
                      <div class="panel-body">
                         
                         <form action="skillsinsert.php" method="POST" class="form-horizontal" role="form">
                                <div class="form-group">
                                    <input type="hidden" name="id" id="input" class="form-control" class="form-control" value="<?php echo $id?>"> 
                                     <input type="hidden" name="skills1" id="input" class="form-control" class="form-control" value="<?php echo $skills1?>"> 
                                    <label for="input-id" class="col-sm-2">skills</label>
                                    
                                    <input type="text" name="skills" id="input" class="form-control"  value="<?php echo $skills?>" >
                                    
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
                                <table class="table table-condensed table-hover">
                                    <thead>
                                        <tr>
                                          
                                            <th>skills</th>
                                            <th>option</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                             <tr>
                                       <?php
                                       include("dbcon.php");
                                       $id=$_SESSION['id'];
                                       $run=mysqli_query($link,"select * from skills where id=$id");
                                       while($row=mysqli_fetch_array($run))
                                        {
                                         ?>
                                         <tr>
                                           
                                            <td><?php echo $row["skills"];?></td>
                                           
                                          <td>
                                             <a href="skills.php?edit=<?php echo $row['id']?>&skills=<?php echo $row["skills"] ?>">   <button type="button" class="btn btn-success">Edit</button></a>
                                                 <a href="skillsinsert.php?delete=<?php echo $row['id']?>&skl=<?php echo $row["skills"]?>" onclick="return confirm('are you sure want to delete?')"><button type="button" class="btn btn-danger" name="delete">delete</button></a> 
                                              </td>
                                         </tr>
                                          
                                         <?php

                                         }
                                        ?>
                                      
                                 
                                    </tbody>
                                </table>
                                
                         </form>
                         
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
