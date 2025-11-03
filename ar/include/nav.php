<style>
    .white{
        color:white !important;
        font-weight:bold;
    }
    
#header .header-body {
  border-top: 0px solid #1eb4d6 !important;
  border-bottom: 0px solid #e1e1e1 !important;
  padding: 0;
  background: transparent !important;
  min-height: unset !important;
}
</style>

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
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- jQuery Validation Plugin (working CDN) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<!-- Your custom JS -->
<script>
$(document).ready(function() {
    $("#myForm").validate({
        rules: {
            name: "required",
            email: {
                required: true,
                email: true
            }
        }
    });
});
</script>
        <meta name="viewport" content="width=device-width, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
        <link rel="shortcut icon" href="<?php echo $sub; ?>img/favicon.png">
        <link rel="stylesheet" href="<?php echo $sub; ?>css/custom.css">
        <script src="<?php echo $sub; ?>vendor/modernizr/modernizr.min.js"></script>
        <link rel="stylesheet" href="https://unpkg.com/swiper/swiper-bundle.min.css" />
  <style>

/* Navbar positioning and transparency */
.body {
    position: absolute; /* Keep it on top of the slider */
    top: 0;
    width: 100%;
    z-index: 1000;
    background-color: rgba(0, 0, 0, 0.4); /* Semi-transparent background */
    transition: background-color 0.3s ease; /* Smooth hover/scroll effect if needed */
}

/* Navbar links */
.navbar-nav .nav-link {
    color: #fff !important; /* White text */
    font-weight: 500;
    transition: color 0.3s ease;
}

.navbar-nav .nav-link:hover {
    color: #000 !important; /* Slight hover effect */
}

/* Brand */
.navbar-brand {
    color: #fff !important;
    font-weight: bold;
}

/* Toggler button */
.navbar-toggler {
    border-color: rgba(255, 255, 255, 0.4);
}

.navbar-toggler-icon {
    filter: invert(1); /* Makes icon visible on dark background */
}

/* Optional: change navbar background on scroll */
.navbar.scrolled {
    background-color: rgba(0, 0, 0, 0.8);
}

    /* Swiper */
    .swiper {
      width: 100%;
      height: 100vh;
    }

    .swiper-slide {
      position: relative;
    }

    .swiper-slide-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    /* Caption animations */
    .caption {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      text-align: center;
      color: #fff;
      z-index: 10;
      width: 100%;
      pointer-events: none;
    }

    .caption h2, .caption img {
      margin: 0;
      opacity: 0;
      font-size: 40px;
      color: white;
      transform: translateX(-100%);
      transition: all 1s ease;
    }

    .caption img {
      transform: translateX(100%);
      width: 100px;
      margin-top: 10px;
    }

    .swiper-slide-active .caption h2 {
      transform: translateX(0);
      opacity: 1;
    }

    .swiper-slide-active .caption img {
      transform: translateX(0);
      opacity: 1;
      transition-delay: 0.3s;
    }

    /* Arrows */
    .swiper-button-prev,
    .swiper-button-next {
      color: #fff;
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background: rgba(0, 0, 0, 0.4);
      display: flex;
      justify-content: center;
      align-items: center;
      top: 50%;
      transform: translateY(-50%);
    }

    .swiper-button-prev {
      left: 20px;
    }

    .swiper-button-next {
      right: 20px;
    }

    .swiper-pagination-bullet {
      background: #fff;
    }

    .swiper-vertical .swiper-button-prev,
    .swiper-vertical .swiper-button-next {
      top: 50% !important;
      transform: translateY(-50%);
    }

    .swiper-vertical .swiper-button-prev {
      left: 20px !important;
      right: auto !important;
    }

    .swiper-vertical .swiper-button-next {
      right: 20px !important;
      left: auto !important;
    }

    nav {
        position: absolute !important;
    }

  </style>
    </head>
    <body>



        <div class="body">
            <header id="header" data-plugin-options="{'stickyEnabled': true, 'stickyEnableOnBoxed': true, 'stickyEnableOnMobile': false,  'stickyStartAt': 180, 'stickySetTop': '-180px', 'stickyChangeLogo': false}">
                <div class="header-body" style="top: 0px;">
              
                  
                    <div class="header-container header-nav header-nav-center">
                        <div class="container">
                            <div class="header-nav-main">
                                <nav>
                                    <ul class="nav nav-pills" id="mainNav">
                                        <li><a class="white" href="<?php echo $sub; ?>home">الرئيسيه</a></li>
                                        <li><a class="white" href="<?php echo $sub; ?>about-us">من نحن</a></li>
                                        <li><a class="white" href="<?php echo $sub; ?>gallery">معرض الصور</a></li>


                                        <li class="dropdown">
                                            <a class="dropdown-toggle white" href="#">
                                                منتجاتنا
                                            </a>
                                            <ul class="dropdown-menu white">
                                                <?php
                                                $MainType = $itemModel->fetchAllMain_type();
                                                if ($MainType) {
                                                    foreach ($MainType as $catMain) {

                                                        echo '<li><a href="' . $sub . 'products/' . $catMain['id'] . '/' . slug($catMain['name_ar']) . '">' . $catMain['name_ar'] . '</a></li>';
                                                    }
                                                }
                                                ?>

                                            </ul>
                                        </li>

                                        <li>
                                            <a class="white" href="<?php echo $sub; ?>contact">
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
                        <li><a href="<?php echo $sub; ?>home">الرئيسيه</a></li>
                        <li><a href="<?php echo $sub; ?>about-us">من نحن</a></li>
                        <li><a href="<?php echo $sub; ?>gallery">معرض الصور</a></li>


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

                                        echo '<li><a href="' . $sub . 'products/' . $catMain['id'] . '/' . slug($catMain['name_ar']) . '">' . $catMain['name_ar'] . '</a></li>';
                                    }
                                }
                                ?>

                            </ul>
                        </li>

                        <li>
                            <a href="<?php echo $sub; ?>contact">
                                إتصل بنا 
                            </a>
                        </li>

                    </ul>
                </div>
            </div>

            <div id="mobile-menu-overlay"></div>



     </div>
