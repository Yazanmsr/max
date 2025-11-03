<?php include 'include/header_function.php'; ?>
<!DOCTYPE html>
<html>
    <head>

        <!-- Basic -->
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">	

        <title><?php echo $website_title_ar; ?> | <?php echo $title; ?></title>
        <meta name="description" content="<?php echo $description; ?>">
        <meta name="keywords" content="<?php echo $keywords; ?>">
        <meta name="author" content="<?php echo $website_title_ar; ?>">
        <meta name="viewport" content="width=device-width, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
        <link rel="shortcut icon" href="<?php echo $sub; ?>img/favicon.png">
        <link rel="stylesheet" href="<?php echo $sub; ?>css/custom.css">
        <link rel="stylesheet" href="<?php echo $sub; ?>css/rtl.css">
        <script src="<?php echo $sub; ?>vendor/modernizr/modernizr.min.js"></script>

    </head>
    <body>

        <div class="body">
            <header id="header" data-plugin-options="{'stickyEnabled': true, 'stickyEnableOnBoxed': true, 'stickyEnableOnMobile': false,  'stickyStartAt': 180, 'stickySetTop': '-180px', 'stickyChangeLogo': false}" style="min-height: 147px;">
                <div class="header-body" style="top: 0px;">
                    <div class="header-top">
                        <div class="container">
                            <div class="dropdowns-container">


                                <div class="header-dropdown lang-dropdown">
                                    <a href="#"><img src="<?php echo $sub; ?>img/ar.png" alt="Arabic">Arabic <i class="fa fa-caret-down"></i></a>

                                    <ul class="header-dropdownmenu">
                                        <li><a href="<?php echo $sub . str_replace("/ar/","",$_SERVER['REQUEST_URI'] ); ?>"><img src="<?php echo $sub; ?>img/en.png" alt="English">English</a></li>
                                        <li><a href=""><img src="<?php echo $sub; ?>img/ar.png" alt="Arabic">Arabic</a></li>
                                    </ul>
                                </div>


                            </div>		

                            <div class="top-menu-area">

                                <ul class="top-menu">
                                    <?php
                                    if ($facebook_state == 0)
                                        echo '<li class="social-facebook hidden-xs"><a href="' . $facebook_link . '" target="_blank"><i class="fa fa-facebook"></i></a></li>';
                                    if ($youtube_state == 0)
                                        echo '<li class="social-youtube hidden-xs"><a href="' . $youtube_link . '" target="_blank"><i class="fa fa-youtube"></i></a></li>';
                                    if ($twitter_state == 0)
                                        echo '<li class="social-twitter hidden-xs"><a href="' . $twitter_link . '" target="_blank"><i class="fa fa-twitter"></i></a></li>';
                                    if ($google_state == 0)
                                        echo '<li class="social-google hidden-xs"><a href="' . $google_link . '" target="_blank"><i class="fa fa-google-plus"></i></a></li>';
                                    if ($instagram_state == 0)
                                        echo '<li class="social-instagram hidden-xs"> <a href="' . $instagram_link . '" target="_blank"><i class="fa fa-instagram"></i></a></li>';
                                    if ($linkedin_state == 0)
                                        echo '<li class="social-linkedin hidden-xs"><a href="' . $linkedin_link . '" target="_blank"><i class="fa fa-linkedin"></i></a></li>';
                                    ?>
                                </ul>
                            </div>
                            <p class="welcome-msg">اهلا بكم في <?php echo $website_title_ar; ?></p>
                        </div>
                    </div>                    
                    <div class="header-container container">
                        <div class="header-row">
                            
                            <div class="header-column">
                                <div class="row">

                                    <div class="header-search">
                                        <a href="#" class="search-toggle"><i class="fa fa-search"></i></a>
                                        <form action="<?php echo $sub; ?>ar/search" method="get">
                                            <div class="header-search-wrapper">
                                                <input type="text" class="form-control" name="q" id="q" placeholder="بحث..." required>
                                                <select id="cat" name="cat">
                                                     <option value="">جميع الأقسام</option>
                                                    <?php
                                                $MainType = $itemModel->fetchAllMain_type();
                                                if ($MainType) {
                                                    foreach ($MainType as $catMain) {

                                                        echo '<option value="' . $catMain['name_ar'] . '">' . $catMain['name_ar'] . '</option>';
                                                    }
                                                }
                                                ?>                                                   
                                                </select>
                                                <button class="btn btn-default" type="submit"><i class="fa fa-search"></i></button>
                                            </div>
                                        </form>
                                    </div>

                                    <a href="#" class="mmenu-toggle-btn" title="Toggle menu">
                                        <i class="fa fa-bars"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="header-column header-column-center">
                                <div class="header-logo">
                                    <a href="<?php echo $sub; ?>ar/home">
                                        <img alt="<?php echo $website_title_ar; ?>" width="200" height="108" src="<?php echo $sub; ?>img/logo.png">
                                    </a>
                                </div>
                            </div>
                            <div class="header-column">
                                <div class="row">


                                    <div class="cart-area">
                                        <div class="custom-block">
                                            <i class="fa fa-phone"></i>
                                            <span><?php echo $tel; ?></span>
                                            <span class="split"></span>
                                            <a href="<?php echo $sub; ?>ar/contact">إتصل بنا</a>
                                        </div>

                                        <div class="cart-dropdown">
                                            <a href="#" class="cart-dropdown-icon">
                                                <i class="minicart-icon"></i>
                                                <span class="cart-info">
                                                    <span class="cart-qty"><?php  if(isset($_SESSION['cart'])) echo count($_SESSION['cart']); else echo '0'; ?></span>
                                                    <span class="cart-text">item(s)</span>
                                                </span>
                                            </a>

                                            
                                                        <?php
                                                         
                                                        if(!empty($_SESSION['cart'])){
                                                            echo '<div class="cart-dropdownmenu right">
                                                <div class="dropdownmenu-wrapper">
                                                    <div class="cart-products">';
                                                             $x= 0;
                                                        foreach ($_SESSION['cart'] as $item_cart) {
                                                            $itemCart = $itemModel->fetchItemById($item_cart[0]);
                                                            $Image = $itemModel->fetchMainImage($itemCart[0]['images_id']);
                                                                 $x = $x + ($item_cart[1] * $itemCart[0]['short_des_eng']);
                                                            echo '<div class="product product-sm">
                                                            <a href="'.$re.'d=' . $item_cart[0] . '" class="btn-remove" title="حذف من السلة">
                                                                <i class="fa fa-times"></i>
                                                            </a>
                                                            <figure class="product-image-area">
                                                                <a href="'.$sub.'ar/product/' . $item_cart[0] . '/' . slug($itemCart[0]['name_ar']) . '" title="' . $itemCart[0]['name_ar'] . '" class="product-image">
                                                                <img src="'.$sub.'data/' . $itemCart[0]['main_section'] . '/' . $itemCart[0]['images_id'] . '/' . $Image[0]['photoName'].'" alt="' . $itemCart[0]['name_ar']  . '">
                                                                    </a>
                                                                    </figure>
                                                            <div class="product-details-area">
                                                                <h2 class="product-name"><a href="'.$sub.'ar/product/' . $item_cart[0] . '/' . slug($itemCart[0]['name_ar']) . '" title="' . $itemCart[0]['name_ar'] . '">' . $itemCart[0]['name_ar'] . '</a></h2>

                                                                <div class="cart-qty-price">
                                                                    '.$item_cart[1].' X <span class="product-price">'.$itemCart[0]['short_des_eng'].' د.أ</span>                                                                      
                                                                </div>
                                                            </div>
                                                        </div>';
                                                        }
                                                        echo '</div>
                                                            <div class="cart-totals">
                                                        المجموع: <span>'.$x .' د.أ</span>
                                                    </div>
                                                    <div class="cart-actions">
                                                        
                                                        <a href="'.$sub.'ar/checkout.php" class="btn btn-primary">إرسال الطلب</a>
                                                    </div>
                                                </div>
                                            </div>';
                                                        }
                                                        ?>
                                                        

                                                    
                                        </div>
                                    </div>                                   
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="header-container header-nav header-nav-center">
                        <div class="container">
                            <div class="header-nav-main">
                                        <nav>
                                            <ul class="nav nav-pills" id="mainNav">
                                                <li><a href="<?php echo $sub; ?>ar/home">الرئيسيه</a></li>
                                                <li><a href="<?php echo $sub; ?>ar/about-us">من نحن</a></li>
                                                <li><a href="<?php echo $sub; ?>ar/gallery">معرض الصور</a></li>


                                                <li class="dropdown">
                                                    <a class="dropdown-toggle" href="#">
                                                        منتجاتنا
                                                    </a>
                                                    <ul class="dropdown-menu">
                                                        <?php
                                                        $MainType = $itemModel->fetchAllMain_type();
                                                        if ($MainType) {
                                                            foreach ($MainType as $catMain) {

                                                                echo '<li><a href="'.$sub.'ar/products/' . $catMain['id'] . '/' . slug($catMain['name_ar']) . '">' . $catMain['name_ar'] . '</a></li>';
                                                            }
                                                        }
                                                        ?>

                                                    </ul>
                                                </li>

                                                <li>
                                                    <a href="<?php echo $sub; ?>ar/contact">
                                                        إتصل بنا 
                                                    </a>
                                                </li>
                                            </ul>
                                        </nav>
                                    </div>
                            </div>
                    </div>
                </div>
            </header>

            <div class="mobile-nav">
                <div class="mobile-nav-wrapper">
                    <ul class="mobile-side-menu">
                        <li><a href="<?php echo $sub; ?>ar/home">الرئيسيه</a></li>
                        <li><a href="<?php echo $sub; ?>ar/about-us">من نحن</a></li>
                        <li><a href="<?php echo $sub; ?>ar/gallery">معرض الصور</a></li>


                        <li>
                            <span class="mmenu-toggle"></span>
                            <a>
                                منتجاتنا
                            </a>
                            <ul>
                                <?php
                                $MainType = $itemModel->fetchAllMain_type();
                                if ($MainType) {
                                    foreach ($MainType as $catMain) {

                                        echo '<li><a href="'.$sub.'ar/products/' . $catMain['id'] . '/' . slug($catMain['name_ar']) . '">' . $catMain['name_ar'] . '</a></li>';
                                    }
                                }
                                ?>

                            </ul>
                        </li>

                        <li>
                            <a href="<?php echo $sub; ?>ar/contact">
                                إتصل بنا 
                            </a>
                        </li>

                    </ul>
                </div>
            </div>

            <div id="mobile-menu-overlay"></div>