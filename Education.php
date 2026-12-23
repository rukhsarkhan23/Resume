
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
        $course="";
        $collagename="";
        $passingyear="";
        if(isset($_GET["edit"]))
            {
            $id=$_GET["edit"];
            $course=$_GET["name"];
            $sql=mysqli_query($link,"select * from education where id=$id and course='$course' ");
            $row=mysqli_fetch_array($sql);
            //$Course=$row["course"];
            $collagename=$row["collage name"];
            $passingyear=$row["passing year"]; 
            }
        ?>
        
    <body>
       
       <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
        <?php
       
      
        ?>
       </div>
       
       <div class="container">
        
        <div class="panel panel-primary">
              <div class="panel-heading">
                    <h3 class="panel-title">Education</h3>
              </div>
              <div class="panel-body">
                    
                    <form action="eduoperation.php" method="POST" class="form-horizontal" role="form">
                         <input type="hidden" name="id" id="input" class="form-control" class="form-control" value="<?php echo $id?>">
                           <?php
                           if($id=="")
                            {
                            ?>
                               <div class="form-group">
                              
                              <label for="input-id" class="col-sm-2">Course</label>
                              
                              <input type="text" name="course" id="input" class="form-control" value="<?php echo $course?>">
                              
                            </div>
                           <?php
                            }
                            else 
                                {
                           ?>
                               <div class="form-group">
                              
                              <label for="input-id" class="col-sm-2">Course</label>
                              
                              <input type="text" name="course" id="input" class="form-control" value="<?php echo $course?>" readonly>
                              
                            </div>
                           <?php
                                }
                           ?>
                             <div class="form-group">
                              
                              <label for="input-id" class="col-sm-2">CollageName</label>
                              
                              <input type="text" name="collage" id="input" class="form-control" value="<?php echo $collagename ?>" >
                              
                            </div>
                             <div class="form-group">
                              
                              <label for="input-id" class="col-sm-2">Passing Year</label>
                              <input type="date" name="year" id="" class="form-control"  value="<?php echo $passingyear?>">
                        </div>
                            </div>
                    
                            
                    
                          
                               <div class="form-group">
                                        <?php
                                        if($id=="")
                                            {
                                                ?>
                                                 <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                                        
                                        <button type="submit" class="btn btn-primary" name="education">save</button>
                                          </div>
                                        <?php
                                            }
                                             else{
                                    ?>
                                    
                                        <div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
                                            
                                            <button type="submit" class="btn btn-success" name="update">update</button>
                                            
                                        </div>
                                        <?php
                                   }
                                    ?>
                                    </div>    
                             </form>

                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>course</th>
                                        <th>collagename</th>
                                        <th>passing year</th>
                                        <th>insert</th>
                                    </tr>
                                </thead>
                                <tbody>
                                   <tr>
                                       <?php
                                       include("dbcon.php");
                                       $id=$_SESSION['id'];
                                       $run=mysqli_query($link,"select * from education where id=$id");
                                       while($row=mysqli_fetch_array($run))
                                        {
                                         ?>
                                         <tr>
                                            <td><?php echo $row["course"];?></td>
                                            <td><?php echo $row["collage name"];?></td>
                                            <td><?php echo $row["passing year"];?></td>

                                            
                                            <td>
                                             <a href="Education.php?edit=<?php echo $row['id']?>&name=<?php echo $row['course']?>"><button type="button" class="btn btn-success" name="edit">Edit</button></a>
                                               <a href="eduoperation.php?delete=<?php echo $row['id']?>&edu=<?php echo $row["course"]?>" onclick="return confirm('are you sure want to delete?')"><button type="button" class="btn btn-danger" name="delete">delete</button></a>
                                              </td>
                                         </tr>

                                         <?php

                                         }
                                         ?>
                                </tbody>
                            </table>
                            
                    
              </div>
        </div>
        
       </div>
       

        <!-- jQuery -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <!-- Bootstrap JavaScript -->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    </body>
</html>
