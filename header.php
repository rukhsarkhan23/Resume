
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
   
    <div class="container" >
    <h1 style="text-align:center;background-color:brown" >Resume Maker</h1>
    <nav class="navbar navbar-inverse"  style="background-color:blue" >
        <a class="navbar-brand" href="#" style="margin-right:210px;"></a>
        <ul class="nav navbar-nav" >
            <li class="">
                <a href="objective.php" style="margin-top:9px;background-color:black" >Objective </a>
            </li>
            <li>
                <a href="Education.php" style="margin-top:9px;background-color:black">Education</a>
            </li>
            <li>
                <a href="Experience.php"style="margin-top:9px;background-color:black" >Experience</a>
            </li>
            <li>
                <a href="skills.php" style="margin-top:9px;background-color:black">Skills</a>
            </li>
            <li>
                <a href="template.php"style="margin-top:9px;background-color:black" >Template</a>
            </li>
              
            <li>
                
                   <?php
                     include("dbcon.php");
                        session_start();
                       // echo "<h4>".  $_SESSION['username']."</h4>";
                     ?>
                
            </li>
            <li>
                <a href="logout.php">
                <button type="button" class="btn btn-danger" >Logout</button>
                </a>
            </li>
        </ul>
    </nav>
    
</div>

    </body>
</html>

