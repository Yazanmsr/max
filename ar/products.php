<?php
include 'include/header.php';
if (isset($_GET['sid'])) {
    $cid = $_GET['sid'];
    $itemSet = $itemModel->fetchItemsByType(0, $cid);
    $name = $itemModel->fetchTypeById($cid);
    $name = $name[0]['name_ar'];
    $cid = $_GET['mid'];
    $subcat = FALSE;
    $maincat = FALSE;
} elseif (isset($_GET['mid'])) {
    $subcat = $itemModel->fetchAllType($_GET['mid']);
    $name = $itemModel->fetchIdMain_type($_GET['mid']);
    $name = $name[0]['name_ar'];
    $mid = $_GET['mid'];
    if (!$subcat) {
        $cid = $_GET['mid'];
        $itemSet = $itemModel->fetchItemsByMain(0, $cid);
    } else {
        $cid = $_GET['mid'];
        $catSet = $subcat;
        $subcat = FALSE;
    }
    $maincat = FALSE;
} else {
    $itemSet = $itemModel->fetchAllMain_type();
    $cid = 'category';
    $name = "الأقسام الرئيسيه";
    $subcat = TRUE;
    $maincat = TRUE;
}
?>
<div role="main" class="main">
    <section class="page-header">
        <div class="container">
            <ul class="breadcrumb">
                <li><a href="<?php echo $sub; ?>ar/home">الرئيسيه</a></li>
                <li class="active"><?php echo $name; ?></li>
            </ul>
        </div>
    </section>

    <div class="container">
        <div class="row">
            <div class="col-md-9 col-md-push-3">
                <div class="toolbar mb-none">
                    <div class="sorter">
                        <div class="sort-by">
                            <?php echo '<h2 class="text-center">' . $name . '</h2>'; ?>
                        </div>
                    </div>
                </div>


                <?php
                $i = 0;
                if (isset($catSet)) {
                    echo '<ul class="products-grid columns4">';
                    foreach ($catSet as $cat) {
                        $itemSet = $itemModel->fetchItemsByType(0, $cat['id']);

                        echo '<div class="col-md-12"><h2 class="type-center">' . $cat['name_ar'] . '</h2></div>';
                        if ($itemSet) {
                            foreach ($itemSet as $item) {
                                $mainImage = $itemModel->fetchMainImage($item['images_id']);
                                echo '<li>
                        <div class="product">
                            <figure class="product-image-area">';
                                if (!$subcat) {
                                    echo '<a href="' . $sub . 'ar/product/' . $item['id'] . '/' . slug($item['name_ar']) . '" title="' . $item['name_ar'] . '" class="product-image">';
                                } else {
                                    if ($maincat) {
                                        echo '<a href="' . $sub . 'ar/products/' . $item['id'] . '/' . slug($item['name_ar']) . '" title="' . $item['name_ar'] . '" class="product-image">';
                                    } else {
                                        echo '<a href="' . $sub . 'ar/products/' . $mid . '/' . $item['id'] . '/' . slug($item['name_ar']) . '" title="' . $item['name_ar'] . '" class="product-image">';
                                    }
                                }
                                $img_url = $sub . 'data/' . $cid . '/' . $item['images_id'] . '/' . $mainImage[0]['photoName'];
                                echo '<img src="' . $sub . 'data/' . $cid . '/' . $item['images_id'] . '/' . $mainImage[0]['photoName'] . '" alt="' . $item['name_ar'] . '">
                                  
                                </a>';
                                if (!$subcat) {
                                    echo '<a href="' . $sub . 'ar/product/' . $item['id'] . '/' . slug($item['name_ar']) . '" class="product-quickview">';
                                } else {
                                    if ($maincat) {
                                        echo '<a href="' . $sub . 'ar/products/' . $item['id'] . '/' . slug($item['name_ar']) . '" class="product-quickview">';
                                    } else {
                                        echo '<a href="' . $sub . 'ar/products/' . $mid . '/' . $item['id'] . '/' . slug($item['name_ar']) . '" class="product-quickview">';
                                    }
                                }

                                echo '<i class="fa fa-share-square-o"></i>
                                    <span>عرض المنتج</span>
                                </a>
                              
                            </figure>
                            <div class="product-details-area">
                                <h2 class="product-name">';
                                if (!$subcat) {
                                    echo '<a href="' . $sub . 'ar/product/' . $item['id'] . '/' . slug($item['name_ar']) . '" title="' . $item['name_ar'] . '">';
                                } else {
                                    if ($maincat) {
                                        echo '<a href="' . $sub . 'ar/products/' . $item['id'] . '/' . slug($item['name_ar']) . '" title="' . $item['name_ar'] . '">';
                                    } else {
                                        echo '<a href="' . $sub . 'ar/products/' . $mid . '/' . $item['id'] . '/' . slug($item['name_ar']) . '" title="' . $item['name_ar'] . '">';
                                    }
                                }

                                echo $item['name_ar'] . '</a></h2>';

                                if (!$maincat) {
                                    if (!empty($item['short_des_eng'])) {
                                        echo '<div class="product-price-box">
                                    <span class="product-price">' . $item['short_des_eng'] . ' د.أ</span>
                                </div>';
                                    }
                                    echo '<div class="product-actions">
                                    <form  method="post" action="" id="cartform' . $i . '" name="add_cart" >
                        <input type="hidden" name="item_id" value="' . $item['id'] . '"/>
                            <input type="hidden" name="img_url" value="' . $img_url . '"/>
                                <input type="hidden" name="item_name" value="' . $item['name_ar'] . '"/>
                                    <input type="hidden" value="1" name="qty"> 
                                                          
                        <button type="submit" form="cartform' . $i++ . '"  class="addtocart" value="أضف إلى السلة "><i class="fa fa-shopping-cart"></i> أضف إلى السلة</button>
                    </form>                                    
                                </div>';
                                }

                                echo '</div>
                        </div>
                    </li>';
                            }
                        }
                    }
                    echo '</ul>';
                } elseif ($itemSet) {
                    if ($maincat) {
                        echo '<ul class="products-grid columns3">';
                    } else {
                        echo '<ul class="products-grid columns4">';
                    }

                    foreach ($itemSet as $item) {
                        $mainImage = $itemModel->fetchMainImage($item['images_id']);
                        echo '<li>
                        <div class="product">
                            <figure class="product-image-area">';
                        if (!$subcat) {
                            echo '<a href="' . $sub . 'ar/product/' . $item['id'] . '/' . slug($item['name_ar']) . '" title="' . $item['name_ar'] . '" class="product-image">';
                        } else {
                            if ($maincat) {
                                echo '<a href="' . $sub . 'ar/products/' . $item['id'] . '/' . slug($item['name_ar']) . '" title="' . $item['name_ar'] . '" class="product-image">';
                            } else {
                                echo '<a href="' . $sub . 'ar/products/' . $mid . '/' . $item['id'] . '/' . slug($item['name_ar']) . '" title="' . $item['name_ar'] . '" class="product-image">';
                            }
                        }
                        $img_url = $sub . 'data/' . $cid . '/' . $item['images_id'] . '/' . $mainImage[0]['photoName'];
                        echo '<img src="' . $sub . 'data/' . $cid . '/' . $item['images_id'] . '/' . $mainImage[0]['photoName'] . '" alt="' . $item['name_ar'] . '">
                                  
                                </a>';
                        if (!$subcat) {
                            echo '<a href="' . $sub . 'ar/product/' . $item['id'] . '/' . slug($item['name_ar']) . '" class="product-quickview">';
                        } else {
                            if ($maincat) {
                                echo '<a href="' . $sub . 'ar/products/' . $item['id'] . '/' . slug($item['name_ar']) . '" class="product-quickview">';
                            } else {
                                echo '<a href="' . $sub . 'ar/products/' . $mid . '/' . $item['id'] . '/' . slug($item['name_ar']) . '" class="product-quickview">';
                            }
                        }

                        echo '<i class="fa fa-share-square-o"></i>
                                    <span>عرض المنتج</span>
                                </a>
                              
                            </figure>
                            <div class="product-details-area">
                                <h2 class="product-name">';
                        if (!$subcat) {
                            echo '<a href="' . $sub . 'ar/product/' . $item['id'] . '/' . slug($item['name_ar']) . '" title="' . $item['name_ar'] . '">';
                        } else {
                            if ($maincat) {
                                echo '<a href="' . $sub . 'ar/products/' . $item['id'] . '/' . slug($item['name_ar']) . '" title="' . $item['name_ar'] . '">';
                            } else {
                                echo '<a href="' . $sub . 'ar/products/' . $mid . '/' . $item['id'] . '/' . slug($item['name_ar']) . '" title="' . $item['name_ar'] . '">';
                            }
                        }

                        echo $item['name_ar'] . '</a></h2>';

                        if (!$maincat) {
                            if (!empty($item['short_des_eng'])) {
                                echo '<div class="product-price-box">
         
                                    <span class="product-price">' . $item['short_des_eng'] . ' د.أ</span>
                                </div>';
                            }
                            echo '<div class="product-actions">
                                    <form  method="post" action="" id="cartform' . $i . '" name="add_cart" >
                        <input type="hidden" name="item_id" value="' . $item['id'] . '"/>
                            <input type="hidden" name="img_url" value="' . $img_url . '"/>
                                <input type="hidden" name="item_name" value="' . $item['name_ar'] . '"/>
                                    <input type="hidden" value="1" name="qty"> 
                                                          
                        <button type="submit" form="cartform' . $i++ . '"  class="addtocart" value="أضف إلى السلة "><i class="fa fa-shopping-cart"></i> أضف إلى السلة</button>
                    </form>                                    
                                </div>';
                        }

                        echo '</div>
                        </div>
                    </li>';
                    }
                    echo '</ul>';
                }
                ?>
            </div>
            <aside class="col-md-3 col-md-pull-9 sidebar shop-sidebar">               
                <?php include 'include/side-bar.php'; ?>
            </aside>
        </div>
    </div>
</div>
<?php include 'include/footer.php'; ?>
</div>

<!-- Vendor -->
<script src="<?php echo $sub; ?>vendor/jquery/jquery.min.js"></script>
<script src="<?php echo $sub; ?>vendor/jquery.appear/jquery.appear.min.js"></script>
<script src="<?php echo $sub; ?>vendor/jquery.easing/jquery.easing.min.js"></script>
<script src="<?php echo $sub; ?>vendor/jquery-cookie/jquery-cookie.min.js"></script>
<script src="<?php echo $sub; ?>vendor/bootstrap/js/bootstrap.min.js"></script>
<script src="<?php echo $sub; ?>vendor/common/common.min.js"></script>
<script src="<?php echo $sub; ?>vendor/jquery.validation/jquery.validation.min.js"></script>
<script src="<?php echo $sub; ?>vendor/jquery.easy-pie-chart/jquery.easy-pie-chart.min.js"></script>
<script src="<?php echo $sub; ?>vendor/jquery.gmap/jquery.gmap.min.js"></script>
<script src="<?php echo $sub; ?>vendor/jquery.lazyload/jquery.lazyload.min.js"></script>
<script src="<?php echo $sub; ?>vendor/isotope/jquery.isotope.min.js"></script>
<script src="<?php echo $sub; ?>vendor/owl.carousel/owl.carousel.min.js"></script>
<script src="<?php echo $sub; ?>vendor/magnific-popup/jquery.magnific-popup.min.js"></script>
<script src="<?php echo $sub; ?>vendor/vide/vide.min.js"></script>

<!-- Theme Base, Components and Settings -->
<script src="<?php echo $sub; ?>js/theme.js"></script>



<!-- Current Page Vendor and Views -->
<script src="<?php echo $sub; ?>js/views/view.contact.js"></script>
<script src="<?php echo $sub; ?>vendor/bootstrap-touchspin/jquery.bootstrap-touchspin.js"></script>
<script src="<?php echo $sub; ?>vendor/elevatezoom/jquery.elevatezoom.js"></script>
<script src="<?php echo $sub; ?>vendor/nouislider/nouislider.min.js"></script>

<!-- Demo -->
<script src="<?php echo $sub; ?>js/demos/demo-shop-9.js"></script>

<!-- Theme Custom -->
<script src="<?php echo $sub; ?>js/custom.js"></script>

<!-- Theme Initialization Files -->
<script src="<?php echo $sub; ?>js/theme.init.js"></script>
</body>
</html>
