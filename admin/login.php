<?php
require_once 'class/user.php';
if (!isset($_SESSION)) {
    session_start();
}
date_default_timezone_set('UTC');
?>
<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>Admin Login</title>

        <!-- Bootstrap Core CSS -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
        
        <script src="js/bootstrap.min.js"></script>
        <link href="css/bootstrap.min.css" rel="stylesheet">
        <!-- Custom CSS -->
         
    </head>
    <body>
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-ex1-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="index.php">Admin Login</a>
            </div>   
            <div class="navbar-collapse collapse navbar-ex1-collapse">
                <ul class="nav navbar-nav">
                    <li><a href="../index.php">Home</a></li>
                </ul>

            </div>
        </nav>

        <div id="page-wrapper">

            <div class="container-fluid">

                <!-- Page Heading -->
                <div class="row">
                    <?php
                    $error = "";
                    if (isset($_POST['submit'])) {
                        if (!empty($_POST['username'])) {
                            if (!empty($_POST['password'])) {
                                $users = new user();
                                $username = $_POST['username'];
                                $password = $_POST['password'];
                                $login = $users->auth($username, $password);
                                if ($login) {
                                    $_SESSION['user_id_escape'] = $login[0]['user_id'];
                                    $type = $users->fetchById($login[0]['user_id']);
                                    $_SESSION['type_escape'] = $type[0]['type'];
                                    $users->lastLogin = date('Y-m-d h:i:s A');
                                    $users->updateLogin($login[0]['user_id']);
                                    echo '<script type="text/javascript">location.href = "index.php";</script>';
                                    
                                } else {
                                    $message = '<div class="alert alert-danger" role="alert"><strong></strong> Wrong Password or Username</div>';
                                }
                            } else {
                                $message = '<div class="alert alert-danger" role="alert"><strong></strong>Please Fill Password</div>';
                            }
                        } else {
                            $message = '<div class="alert alert-danger" role="alert"><strong></strong>Please Fill Data</div>';
                        }
                    }
                    ?>
                    <div class="col-md-4"> </div>
                    <div class="col-md-4">
                        <h2 style="margin-top: 70px">Login</h2>    

                        <form role="form" action="" method="POST" class="form-control1" style="border: 3px solid rgb(171, 149, 149);
                              border-radius: 5px;
                              padding: 20px;">
                              <?php
                              if (isset($message)) {
                                  echo $message;
                              }
                              ?>             
                            <div class="form-group">
                                <label for="usr">Username:</label>
                                <input type="text" class="form-control" name="username" id="usr">
                            </div>
                            <div class="form-group">
                                <label for="comment">Password:</label>
                                <input type="password" class="form-control" name="password" id="usr">

                            </div>
                            <div class="form-group">

                                <input type="submit" name="submit" class="btn btn-info" value="Login">
                            </div>

                        </form>
                    </div>
                    <div class="col-md-4"> </div>
                </div>
            </div>
        </div>

    </body>
</html>

