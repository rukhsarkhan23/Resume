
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
      

       <div class="container">
        
        <div class="panel panel-primary">
              <div class="panel-heading">
                    <h3 class="panel-title">Registration</h3>
              </div>
              <div class="panel-body">
                  
                  <form action="regisop.php" method="POST" class="form-horizontal" role="form">
                      
                         <div class="form-group">
                  <label for="input-id" class="col-sm-2">Name</label>
                  
                   
                   <input type="text" name="name" id="inputname" class="form-control" value="" required="required">
                                   
              </div>
               <div class="form-group">
                  
                  <label for="input-id" class="col-sm-2">username</label>
                  
                  <input type="name" name="username" id="input" class="form-control" value="" required="required" >
                  
              </div>
               <div class="form-group">
                  
                  <label for="input-id" class="col-sm-2">Email</label>
                  
                  <input type="Email" name="email" id="input" class="form-control" value="" required="required" >
                  
              </div>
               <div class="form-group">
                  
                  <label for="input-id" class="col-sm-2">Password</label>
                  
                  <input type="text" name="password" id="input" class="form-control" value="" required="required">
                  
              </div>
              <div class="form-group">
                  
                  <label for="input-id" class="col-sm-2">RePassword</label>
                  
                  <input type="text" name="repassword" id="input" class="form-control" value="" required="required" >
                  
              </div>
               <div class="form-group">
                <div class="col-sm-10 col-sm-offset-2">
                <button type="submit" class="btn btn-primary" name="Register">Register</button>
                <p>Already have an account?<a href="login.php">Login</a>
                  </div>
                </div>
             </div>
               
             </form>
            </div>    
       
       <div class="col-xs-2 col-sm-2 col-md-2 col-lg-2">
        
       </div>
       
        <!-- jQuery -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
        <!-- Bootstrap JavaScript -->
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    </body>
</html>
