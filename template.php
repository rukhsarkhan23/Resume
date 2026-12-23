 <?php
        include("dbcon.php");
        session_start();
        $username= $_SESSION['username'];
        $id= $_SESSION['id']
        ?>
        
        <!DOCTYPE html>
        <html lang="">
              <head>
                     <meta charset="utf-8">
                     <meta http-equiv="X-UA-Compatible" content="IE=edge">
                     <meta name="viewport" content="width=device-width, initial-scale=1">
                    
                     <!-- Bootstrap CSS -->
                     <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css" rel="stylesheet">
        
                     <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
                     <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
                     <!--[if lt IE 9]>
                            <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.3/html5shiv.js"></script>
                            <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
                     <![endif]-->
                     <link rel="stylesheet" href="style.css">
              </head>
              <body>
                      <div class="container">
                            <?php
                              $run=mysqli_query($link,"select * from registration where id=$id");
                                       while($row=mysqli_fetch_array($run))
                                        {
                                         ?>
                                           <h1 class="text-center"> <?php echo $row["Name"];?></h1>

                                         <?php

                                         }
                            ?>
                            <h5><b>Objective:</b></h5>
                                <?php
                              $run=mysqli_query($link,"select * from objective where id=$id");
                                       while($row=mysqli_fetch_array($run))
                                        {
                                         ?>
                                           <p> <?php echo $row["objective"];?></p>
                                          

                                         <?php

                                         }
                            ?>
                                 <h5><b>Skills:</b></h5>
                              <?php
                              $run=mysqli_query($link,"select * from skills where id=$id");
                                       while($row=mysqli_fetch_array($run))
                                        {
                                         ?>
                                           <li> <?php echo $row["skills"];?></li>
                                          

                                         <?php

                                         }
                                         ?>

                         <h5><b>Education:</b></h5>
                      <div class="col-xs-5 col-sm-5 col-md-5 col-lg-5">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>course</th>
                                        <th>collagename</th>
                                        <th>passing year</th>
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
                                         </tr>

                                         <?php

                                         }
                                         ?>
                                </tbody>
                            </table>
                                   </div>
                                   <br>


                                      
                           <div class="col-xs-9 col-sm-9 col-md-9 col-lg-9">
                           <h5><b>Experience</b></h5>
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                       
                                        <th>Job Title</th>
                                        <th>Company Name</th>
                                        <th>start name</th>
                                        <th>end name</th>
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
                                            
                                         </tr>
                                          
                                         <?php

                                         }
                                        ?>
                                      
                                    </tr>  
                            </table>
                              </div>
                         
                           
                      


 
                            
                     </div>
        
                     <!-- jQuery -->
                     <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
                     <!-- Bootstrap JavaScript -->
                     <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
              </body>
        </html>
        
       
        