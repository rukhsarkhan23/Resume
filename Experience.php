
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
    <body>
         <?php
        include("header.php");
        include("dbcon.php");
        $id="";
        $job="";
        $companyname="";
        $start="";
        $end1="";
        if(isset($_GET["edit"]))
            {
            $id=$_GET["edit"]; //same name as table
            $job=$_GET["job"];
            $job1=$_GET["job"];
            $sql=mysqli_query($link,"SELECT * FROM `experience` WHERE id=$id and JobTitle='$job'");
            $row=mysqli_fetch_array($sql);
        //  $job=$row["Job Title"];
            $companyname=$row["CompanyName"]; 
            $start=$row["StartDate"];
            $end1=$row["enddate"];
            }
        ?>
       <div class="container">
        
      
            <?php
       
        ?>
        <div class="panel panel-primary">
              <div class="panel-heading">
                    <h3 class="panel-title">Experience</h3>
              </div>
              <div class="panel-body">
                    
                    <form action="Exp.php" method="POST" class="form-horizontal" role="form">
                        <input type="hidden" name="id" id="input" class="form-control" class="form-control" value="<?php echo $id?>">
                         <input type="hidden" name="job1" id="input" class="form-control" class="form-control" value="<?php echo $job1?>">
                            <div class="form-group">

                             <label for="input-id" class="col-sm-2">Job Title</label>
                            <input type="text" name="job" id="input" class="form-control"   value="<?php echo $job ?>">
                            </div>
                             <div class="form-group">
                             <label for="input-id" class="col-sm-2">Company Name</label>
                            <input type="text" name="company" id="input" class="form-control"   value="<?php echo $companyname?>">
                            </div>
                             <div class="form-group">
                             <label for="input-id" class="col-sm-2">start date</label>
                            <input type="date" name="start" id="input" class="form-control"  value="<?php echo $start?>">
                            </div>
                    
                             <div class="form-group">
                             <label for="input-id" class="col-sm-2">end date</label>
                           <input type="date" name="end" id="input" class="form-control"  value="<?php echo $end1?>">
                            </div>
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
                            <table class="table table-bordered 0">
                                <thead>
                                    <tr>
                                       
                                        <th>Job Title</th>
                                        <th>Company Name</th>
                                        <th>start name</th>
                                        <th>end name</th>
                                        <th>Option</th>
                                          
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                       <?php
                                       include("dbcon.php");
                                       $id=$_SESSION['id'];
                                       $run=mysqli_query($link,"select * from experience where id=$id");
                                       while($row=mysqli_fetch_array($run))
                                        {
                                         ?>
                                         <tr>
                                             
                                            <td><?php echo $row["JobTitle"];?></td>
                                            <td><?php echo $row["CompanyName"];?></td>
                                            <td><?php echo $row["StartDate"];?></td>
                                            <td><?php echo $row["enddate"];?></td>
                                            <td>
                                             <a href="Experience.php?edit=<?php echo $row['id']?>&job=<?php echo $row["JobTitle"] ?>">   <button type="button" class="btn btn-success">Edit</button></a>
                                                 <a href="Exp.php?delete=<?php echo $row['id']?>&exp=<?php echo $row["JobTitle"]?>" onclick="return confirm('are you sure want to delete?')"><button type="button" class="btn btn-danger" name="delete">delete</button></a> 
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
       
        <!-- jQuery -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <!-- Bootstrap JavaScript -->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    </body>
</html>
