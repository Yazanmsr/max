<?php
if (!isset($_SESSION)) {
    session_start();
}
date_default_timezone_set('UTC');

function getpage() {
    $path = $_SERVER['PHP_SELF'];
    $file = basename($path, ".php");
    return $file;
}
$lng = 0;
$seo = TRUE;
require_once 'class/user.php';
if (isset($_SESSION['user_id_escape'])) {
    $user_id = $_SESSION['user_id_escape'];
    $showUser = new user();
    $rows = $showUser->fetchById($user_id);
    if ($rows) {
        $firstname = $rows[0]['first_name'];
        $lastname = $rows[0]['last_name'];
    }
    if ($_SESSION['type_escape'] == 0) {
        if (getpage() == 'users')
            header("Location: index.php");
    }
} else {
    header("Location: ../admin/login.php");
    exit;
}
include_once 'class/items_cl.php';
?>
<!DOCTYPE HTML>
<html>
    <head>
        <title>Admin Panel</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
        <!-- Bootstrap Core CSS -->
        <link href="css/bootstrap.min.css" rel='stylesheet' type='text/css' />
        <!-- Custom CSS -->
        <link href="css/style.css" rel='stylesheet' type='text/css' />
        <!-- Graph CSS -->
        <link href="css/lines.css" rel='stylesheet' type='text/css' />
        <link href="css/font-awesome.css" rel="stylesheet"> 
        <!-- jQuery -->
        <script src="js/jquery.min.js"></script>
        <!----webfonts--->
        <link href='//fonts.googleapis.com/css?family=Roboto:400,100,300,500,700,900' rel='stylesheet' type='text/css'>
        <!---//webfonts--->    
        <!-- Nav CSS -->
        <link href="css/custom.css" rel="stylesheet">
        <!-- Metis Menu Plugin JavaScript -->
        <script src="js/metisMenu.min.js"></script>
        <script src="js/custom.js"></script>
        <!-- Graph JavaScript -->
        <script src="js/d3.v3.js"></script>
        <script src="js/rickshaw.js"></script>
        <script src="js/Chart.js"></script>


        <script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
        <!-- datetime picker include --> 
        <script type="text/javascript" src="js/jquery.min.js"></script>
        <script type="text/javascript" src="js/moment.js"></script>
        <script type="text/javascript" src="js/bootstrap-datetimepicker.js"></script>
        <link rel="stylesheet" href="css/bootstrap-datetimepicker.css" />
        <!-- end of datetime picker include --> 

    </head>
    <body>
        <div id="wrapper">
            <!-- Navigation -->
            <nav class="top1 navbar navbar-default navbar-static-top" role="navigation" style="margin-bottom: 0">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                    <a class="navbar-brand" href="index.php">Admin</a>
                </div>
                <!-- /.navbar-header -->
                <ul class="nav navbar-nav navbar-right">
                    <?php ?>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle avatar" data-toggle="dropdown"><img src="images/setting.png"><span class="badge"></span></a>
                        <ul class="dropdown-menu">

                            <li class="dropdown-menu-header text-center">
                                <strong>Account</strong>
                                <?php
                                if ($_SESSION['type_escape'] == 1) {
                                    echo '</li>
                           
                            <li class="m_2"><a href="users.php"><i class="fa fa-user"></i> Manage Users</a></li>
                            
                           
                            ';
                                }
                                ?>
                            <li class="m_2"><a href="change-pass.php"><i class="fa fa-shield"></i> Change Password</a></li>
                            <li class="m_2"><a href="logout.php"><i class="fa fa-lock"></i> Logout</a></li>	
                        </ul>
                    </li>

                </ul>
                <!--
                <form class="navbar-form navbar-right">
                    <input type="text" class="form-control" value="Search..." onfocus="this.value = '';" onblur="if (this.value == '') {
                                this.value = 'Search...';
                            }">
                </form>
                -->
                <div class="navbar-default sidebar" role="navigation">
                    <div class="sidebar-nav navbar-collapse">
                        <ul class="nav" id="side-menu">
                            <li>
                                <a href="index.php"><i class="fa fa-dashboard fa-fw nav_icon"></i>Dashboard</a>
                            </li>
                            <li>
                                <a href="main_info.php"><i class="fa fa-indent nav_icon"></i>Main info</a>
                            </li>
                            <li>
                                <a href="slides.php"><i class="fa fa-indent nav_icon"></i>Manage Slides</a>
                            </li>
                            <li>
                                <a href="pages.php?id=2&name=Home Page"><i class="fa fa-indent nav_icon"></i>Manage Home Page</a>
                            </li>
                            <li>
                                <a href="pages.php?id=3&name=About Us"><i class="fa fa-indent nav_icon"></i>Manage About Page</a>
                            </li>
                            <li>
                                <a href="main_type.php"><i class="fa fa-indent nav_icon"></i>Manage Main Category</a>
                            </li>
                             
                            
                             <!--<li>
                                <a href="pages.php?id=0&name=Privacy and Policy"><i class="fa fa-indent nav_icon"></i>Privacy Policy</a>
                            </li>-->
                            
                            <li>
                               <?php
                                $categoryModel = new items();
                                $category = $categoryModel->fetchAllMain_type();
                                if ($lng == 0 or $lng == 1) {
                                    echo '<a href="items.php?page='.$category[0]['name_eng'].'"><i class="fa fa-indent nav_icon"></i>Manage Products</a>';
                                }else{
                                     echo '<a href="items.php?page='.$category[0]['name_ar'].'"><i class="fa fa-indent nav_icon"></i>Manage Products</a>';
                                }
                                
                                ?>
                                
                            </li>
                            <!--<li>
                                <a href="comments.php"><i class="fa fa-indent nav_icon"></i>Manage Comments</a>
                            </li>     
                            <li>
                                <a href="items.php?page=Articles"><i class="fa fa-indent nav_icon"></i>Manage Articles</a>
                            </li> 
                            <li>
                                <a href="news.php"><i class="fa fa-indent nav_icon"></i>Manage News</a>
                            </li>
                            
                            --> 
                          <!--
                            <li>
                                <a href="subscribe.php"><i class="fa fa-indent nav_icon"></i>Subscribed Data</a>
                            </li>-->
                            
                            <li>
                                <a href="gallery.php"><i class="fa fa-indent nav_icon"></i>Manage Gallery</a>
                            </li>
                            <!--<li>
                                <a href="youtube.php"><i class="fa fa-indent nav_icon"></i>Manage Videos</a>
                            </li> --> 
                            <li>
                                <a href="clients.php"><i class="fa fa-indent nav_icon"></i>Manage Clients</a>
                            </li>
                             <!--<li>
                                <a href="job_opport.php"><i class="fa fa-indent nav_icon"></i>Job Opportunities</a>
                            </li>
                           <li>
                                <a href="applicant_CV.php"><i class="fa fa-indent nav_icon"></i>Applicant CV</a>
                            </li> --> 



                        </ul>
                    </div>
                    <!-- /.sidebar-collapse -->
                </div>
                <!-- /.navbar-static-side -->
            </nav>


