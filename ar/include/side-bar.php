<form action="<?php echo $sub; ?>ar/search" method="get">
        <div class="sidebar-search">
            <input type="text" class="form-control" name="q" id="q" placeholder="بحث ..." required="">
            <button class="btn btn-default" type="submit"><i class="fa fa-search"></i></button>
        </div>
    </form>
<div class="panel-group">
    <div class="panel panel-default">
        
        <div class="panel-heading">
            <h4 class="panel-title">
                <a class="accordion-toggle" data-toggle="collapse" href="#panel-filter-category">
                    الأقسام الرئيسيه
                </a>
            </h4>
        </div>
        <div id="panel-filter-category" class="accordion-body collapse in">
            <div class="panel-body">
                <ul>
                    <?php
                    $categorySet = $itemModel->fetchAllMain_type();
                    if ($categorySet) {
                        foreach ($categorySet as $category) {
                            echo '<li><a href="' . $sub . 'ar/products/' . $category['id'] . '/' . slug($category['name_ar']) . '">' . $category['name_ar'] . '</a></li>';
                        }
                    }
                    ?> 

                </ul>
            </div>
        </div>
        
    

    </div>

</div>
<?php
                                                         
                                                        if(!empty($_SESSION['cart'])){
                                                            echo '<h4 class="panel-title"><i class="fa fa-shopping-cart"></i> سلة التسوق</h4>';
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



<?php
if ($catalog_state == 0) {
    echo '<div class="text-center"><a href="'.$sub .'data/' . str_replace(" ", "-", $website_title_eng . "-catalog.pdf") . '" class="btn btn-primary center" download="">تحميل الكتالوج</a></div>';
}
?>
<!--end: widget newsletter-->
